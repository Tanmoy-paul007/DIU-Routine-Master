<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../../includes/db.php';

if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $pdo->prepare("DELETE FROM courses WHERE course_id = ?")->execute([$id]);
    header('Location: courses.php');
    exit;
}

$courses = $pdo->query("SELECT c.*, d.department_name FROM courses c LEFT JOIN departments d ON c.department_id = d.department_id ORDER BY c.course_id")->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<h3>Courses</h3>
<a href="course_form.php" class="btn btn-success mb-2">Add Course</a>
<table class="table table-bordered">
<thead><tr><th>#</th><th>Code</th><th>Title</th><th>Credit</th><th>Department</th><th>Action</th></tr></thead>
<tbody>
<?php foreach ($courses as $c): ?>
<tr>
  <td><?= $c['course_id'] ?></td>
  <td><?= htmlspecialchars($c['course_code']) ?></td>
  <td><?= htmlspecialchars($c['course_title']) ?></td>
  <td><?= $c['credit'] ?></td>
  <td><?= htmlspecialchars($c['department_name']) ?></td>
  <td>
    <a class="btn btn-sm btn-primary" href="course_form.php?id=<?= $c['course_id'] ?>">Edit</a>
    <a class="btn btn-sm btn-danger" href="courses.php?delete_id=<?= $c['course_id'] ?>" onclick="return confirm('Delete?')">Delete</a>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<a href="dashboard.php" class="btn btn-secondary">Back</a>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
