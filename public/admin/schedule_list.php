<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../../includes/db.php';

// delete schedule
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $pdo->prepare("DELETE FROM routine WHERE routine_id = ?")->execute([$id]);
    header('Location: schedule_list.php');
    exit;
}

$sql = "SELECT r.*, c.course_code, c.course_title, t.name as teacher_name 
        FROM routine r
        JOIN courses c ON r.course_id = c.course_id
        JOIN teachers t ON r.teacher_id = t.teacher_id
        ORDER BY FIELD(r.day_of_week,'Sat','Sun','Mon','Tue','Wed','Thu','Fri'), r.start_time";
$routines = $pdo->query($sql)->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<h3>Schedules</h3>
<?php if (isset($_GET['success'])) echo "<div class='alert alert-success'>Schedule added.</div>"; ?>
<table class="table table-bordered table-sm">
<thead><tr><th>#</th><th>Day</th><th>Time</th><th>Course</th><th>Teacher</th><th>Section</th><th>Room</th><th>Action</th></tr></thead>
<tbody>
<?php foreach ($routines as $r): ?>
<tr>
  <td><?= $r['routine_id'] ?></td>
  <td><?= $r['day_of_week'] ?></td>
  <td><?= $r['start_time'] ?> - <?= $r['end_time'] ?></td>
  <td><?= htmlspecialchars($r['course_code'] . ' - ' . $r['course_title']) ?></td>
  <td><?= htmlspecialchars($r['teacher_name']) ?></td>
  <td><?= htmlspecialchars($r['section']) ?></td>
  <td><?= htmlspecialchars($r['room_no']) ?></td>
  <td>
    <a class="btn btn-sm btn-danger" href="schedule_list.php?delete_id=<?= $r['routine_id'] ?>" onclick="return confirm('Delete schedule?')">Delete</a>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<a href="schedule.php" class="btn btn-success">Create New</a>
<a href="dashboard.php" class="btn btn-secondary">Back</a>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
