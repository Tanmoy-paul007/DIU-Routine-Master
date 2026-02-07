<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../../includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$name = $email = $phone = $department_id = '';
$errors = [];

// fetch departments for dropdown
$departments = $pdo->query("SELECT * FROM departments ORDER BY department_name")->fetchAll();

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM teachers WHERE teacher_id = ?");
    $stmt->execute([$id]);
    $teacher = $stmt->fetch();
    if ($teacher) {
        $name = $teacher['name'];
        $email = $teacher['email'];
        $phone = $teacher['phone'];
        $department_id = $teacher['department_id'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $department_id = $_POST['department_id'] ?: null;

    if (!$name || !$email) $errors[] = "Name and Email are required";

    if (empty($errors)) {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE teachers SET name=?, email=?, phone=?, department_id=? WHERE teacher_id=?");
            $stmt->execute([$name, $email, $phone, $department_id, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO teachers (name,email,phone,department_id) VALUES (?,?,?,?)");
            $stmt->execute([$name, $email, $phone, $department_id]);
        }
        header('Location: teachers.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>
<h3><?= $id ? "Edit Teacher" : "Add Teacher" ?></h3>
<?php foreach ($errors as $e) echo "<div class='alert alert-danger'>" . htmlspecialchars($e) . "</div>"; ?>
<form method="post">
  <div class="mb-2"><input name="name" class="form-control" placeholder="Name" value="<?= htmlspecialchars($name) ?>"></div>
  <div class="mb-2"><input name="email" class="form-control" placeholder="Email" value="<?= htmlspecialchars($email) ?>"></div>
  <div class="mb-2"><input name="phone" class="form-control" placeholder="Phone" value="<?= htmlspecialchars($phone) ?>"></div>
  <div class="mb-2">
    <select name="department_id" class="form-control">
      <option value="">Select Department</option>
      <?php foreach ($departments as $d): ?>
        <option value="<?= $d['department_id'] ?>" <?= $department_id == $d['department_id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['department_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button class="btn btn-primary"><?= $id ? "Update" : "Add" ?></button>
  <a class="btn btn-secondary" href="teachers.php">Back</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
