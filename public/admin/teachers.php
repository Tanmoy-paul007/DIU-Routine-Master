<?php
session_start();

require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../../includes/db.php';

// Simple CSRF token
if (!isset($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        // fallback
        $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
    }
}

// Handle deletion (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    // validate token
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $_SESSION['error'] = "Invalid request token. Please try again.";
        header('Location: teachers.php');
        exit;
    }

    $id = (int)$_POST['delete_id'];

    try {
        // check for dependent routine rows
        $stmt = $pdo->prepare("SELECT COUNT(*) AS cnt FROM routine WHERE teacher_id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $count = (int)$row['cnt'];

        if ($count > 0) {
            // cannot delete
            $_SESSION['error'] = "Cannot delete teacher (ID: $id). This teacher is assigned to $count routine record(s). Reassign or delete those routines first.";
            header('Location: teachers.php');
            exit;
        }

        // safe to delete
        $del = $pdo->prepare("DELETE FROM teachers WHERE teacher_id = ?");
        $del->execute([$id]);

        $_SESSION['success'] = "Teacher (ID: $id) deleted successfully.";
        header('Location: teachers.php');
        exit;

    } catch (PDOException $e) {
        // log error in production; show friendly message here
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        header('Location: teachers.php');
        exit;
    }
}

// Fetch teachers
try {
    $teachers = $pdo->query("SELECT t.*, d.department_name 
                             FROM teachers t 
                             LEFT JOIN departments d ON t.department_id = d.department_id 
                             ORDER BY t.teacher_id")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // handle fetch error
    die("DB error: " . htmlspecialchars($e->getMessage()));
}

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="container mt-3">
  <h3>Teachers</h3>

  <?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
  <?php endif; ?>

  <?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
  <?php endif; ?>

  <a href="teacher_form.php" class="btn btn-success mb-2">Add New Teacher</a>

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Department</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php if (count($teachers) === 0): ?>
      <tr><td colspan="6" class="text-center">No teachers found.</td></tr>
    <?php else: ?>
      <?php foreach ($teachers as $t): ?>
      <tr>
        <td><?= htmlspecialchars($t['teacher_id']) ?></td>
        <td><?= htmlspecialchars($t['name']) ?></td>
        <td><?= htmlspecialchars($t['email']) ?></td>
        <td><?= htmlspecialchars($t['phone']) ?></td>
        <td><?= htmlspecialchars($t['department_name']) ?></td>
        <td>
          <a class="btn btn-sm btn-primary" href="teacher_form.php?id=<?= urlencode($t['teacher_id']) ?>">Edit</a>

          <!-- Delete form (POST) -->
          <form method="post" action="teachers.php" style="display:inline" onsubmit="return confirm('Delete this teacher? This action cannot be undone.');">
            <input type="hidden" name="delete_id" value="<?= htmlspecialchars($t['teacher_id']) ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>

  <a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
