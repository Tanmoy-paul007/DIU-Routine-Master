<?php
// public/view_teacher.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

// fixed weekday list (in desired display order)
$weekdays = ['Sat','Sun','Mon','Tue','Wed','Thu','Fri'];

$teacher_id = isset($_GET['teacher_id']) ? (int)$_GET['teacher_id'] : 0;
$day = in_array($_GET['day'] ?? '', $weekdays, true) ? $_GET['day'] : ''; // validated day
$routines = [];

// fetch teachers for dropdown
$teachers = $pdo->query("SELECT teacher_id, name FROM teachers ORDER BY name")->fetchAll();

if ($teacher_id) {
    // if day specified, filter by day; otherwise fetch all days (useful to show all)
    if ($day) {
        $sql = "SELECT r.*, c.course_code, c.course_title
                FROM routine r
                JOIN courses c ON r.course_id = c.course_id
                WHERE r.teacher_id = ? AND r.day_of_week = ?
                ORDER BY r.start_time";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$teacher_id, $day]);
    } else {
        $sql = "SELECT r.*, c.course_code, c.course_title
                FROM routine r
                JOIN courses c ON r.course_id = c.course_id
                WHERE r.teacher_id = ?
                ORDER BY FIELD(r.day_of_week,'Sat','Sun','Mon','Tue','Wed','Thu','Fri'), r.start_time";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$teacher_id]);
    }
    $routines = $stmt->fetchAll();
}
?>

<h3>View Routine by Teacher</h3>

<form method="get" class="mb-3">
  <select name="teacher_id" class="form-control col-md-4 d-inline-block" required>
    <option value="">Select Teacher</option>
    <?php foreach ($teachers as $t): ?>
      <option value="<?= $t['teacher_id'] ?>"
        <?= ($t['teacher_id'] == $teacher_id) ? 'selected' : '' ?>>
        <?= htmlspecialchars($t['name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <button class="btn btn-primary ms-2">View</button>
</form>

<?php if ($teacher_id): ?>

  <!-- day tabs -->
  <div class="mb-3">
    <?php foreach ($weekdays as $d): 
        // build URL preserving teacher_id; clicking sets day filter
        $url = '?teacher_id=' . urlencode($teacher_id) . '&day=' . urlencode($d);
        $active = ($day === $d) ? 'btn-primary' : 'btn-outline-primary';
    ?>
      <a class="btn <?= $active ?> btn-sm me-1 mb-1" href="<?= $url ?>"><?= $d ?></a>
    <?php endforeach; ?>
    <a class="btn <?= $day === '' ? 'btn-primary' : 'btn-outline-secondary' ?> btn-sm ms-2 mb-1" href="?teacher_id=<?= urlencode($teacher_id) ?>">All Days</a>
  </div>

  <?php if ($routines): ?>
    <table class="table table-bordered">
      <thead>
        <tr><th>Day</th><th>Time</th><th>Course</th><th>Section</th><th>Room</th></tr>
      </thead>
      <tbody>
      <?php foreach ($routines as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['day_of_week']) ?></td>
          <td><?= htmlspecialchars($r['start_time']) ?> - <?= htmlspecialchars($r['end_time']) ?></td>
          <td><?= htmlspecialchars($r['course_code'] . ' - ' . $r['course_title']) ?></td>
          <td><?= htmlspecialchars($r['section']) ?></td>
          <td><?= htmlspecialchars($r['room_no']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="alert alert-info">No routines found<?= $day ? " for $day" : "" ?> for the selected teacher.</div>
  <?php endif; ?>

<?php else: ?>
  <div class="alert alert-secondary">Please select a teacher to view their routine.</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
