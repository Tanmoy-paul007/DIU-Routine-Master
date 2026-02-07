<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../../includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$course_code = $course_title = $credit = $department_id = '';
$errors = [];

$departments = $pdo->query("SELECT * FROM departments ORDER BY department_name")->fetchAll();

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE course_id = ?");
    $stmt->execute([$id]);
    $course = $stmt->fetch();
    if ($course) {
        $course_code = $course['course_code'];
        $course_title = $course['course_title'];
        $credit = $course['credit'];
        $department_id = $course['department_id'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_code = trim($_POST['course_code'] ?? '');
    $course_title = trim($_POST['course_title'] ?? '');
    $credit = trim($_POST['credit'] ?? '0');
    $department_id = $_POST['department_id'] ?: null;

    if (!$course_code || !$course_title) $errors[] = "Course code and title required";

    if (empty($errors)) {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE courses SET course_code=?, course_title=?, credit=?, department_id=? WHERE course_id=?");
            $stmt->execute([$course_code, $course_title, $credit, $department_id, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO courses (course_code, course_title, credit, department_id) VALUES (?,?,?,?)");
            $stmt->execute([$course_code, $course_title, $credit, $department_id]);
        }
        header('Location: courses.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>
<h3><?= $id ? "Edit Course" : "Add Course" ?></h3>
<?php foreach ($errors as $e) echo "<div class='alert alert-danger'>" . htmlspecialchars($e) . "</div>"; ?>
<form method="post">
  <div class="mb-2"><input name="course_code" class="form-control" placeholder="Course Code" value="<?= htmlspecialchars($course_code) ?>"></div>
  <div class="mb-2"><input name="course_title" class="form-control" placeholder="Course Title" value="<?= htmlspecialchars($course_title) ?>"></div>
  <div class="mb-2"><input name="credit" class="form-control" placeholder="Credit" value="<?= htmlspecialchars($credit) ?>"></div>
  <div class="mb-2">
    <select name="department_id" class="form-control">
      <option value="">Select Department</option>
      <?php foreach ($departments as $d): ?>
        <option value="<?= $d['department_id'] ?>" <?= $department_id == $d['department_id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['department_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button class="btn btn-primary"><?= $id ? "Update" : "Add" ?></button>
  <a class="btn btn-secondary" href="courses.php">Back</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
