<?php
// public/view_section.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

// fixed weekday list (in desired display order)
$weekdays = ['Sat','Sun','Mon','Tue','Wed','Thu','Fri'];

$section = isset($_GET['section']) ? trim($_GET['section']) : '';
$day = in_array($_GET['day'] ?? '', $weekdays, true) ? $_GET['day'] : '';
$routines = [];

$sections = $pdo->query("SELECT DISTINCT section FROM routine ORDER BY section")->fetchAll(PDO::FETCH_COLUMN);

if ($section) {
    if ($day) {
        $sql = "SELECT r.*, c.course_title, t.name as teacher_name
                FROM routine r
                JOIN courses c ON r.course_id = c.course_id
                JOIN teachers t ON r.teacher_id = t.teacher_id
                WHERE r.section = ? AND r.day_of_week = ?
                ORDER BY r.start_time";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$section, $day]);
    } else {
        $sql = "SELECT r.*, c.course_title, t.name as teacher_name
                FROM routine r
                JOIN courses c ON r.course_id = c.course_id
                JOIN teachers t ON r.teacher_id = t.teacher_id
                WHERE r.section = ?
                ORDER BY FIELD(r.day_of_week,'Sat','Sun','Mon','Tue','Wed','Thu','Fri'), r.start_time";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$section]);
    }
    $routines = $stmt->fetchAll();
}
?>

<h3>View Routine by Section</h3>

<form method="get" class="mb-3">
  <select name="section" class="form-control col-md-3 d-inline-block" required>
    <option value="">Select Section</option>
    <?php foreach ($sections as $s): ?>
      <option value="<?= htmlspecialchars($s) ?>" <?= ($s === $section) ? 'selected' : '' ?>><?= htmlspecialchars($s) ?></option>
    <?php endforeach; ?>
  </select>

  <button class="btn btn-primary ms-2">View</button>
</form>

<?php if ($section): ?>

  <!-- day tabs -->
  <div class="mb-3">
    <?php foreach ($weekdays as $d):
        $url = '?section=' . urlencode($section) . '&day=' . urlencode($d);
        $active = ($day === $d) ? 'btn-primary' : 'btn-outline-primary';
    ?>
      <a class="btn <?= $active ?> btn-sm me-1 mb-1" href="<?= $url ?>"><?= $d ?></a>
    <?php endforeach; ?>
    <a class="btn <?= $day === '' ? 'btn-primary' : 'btn-outline-secondary' ?> btn-sm ms-2 mb-1" href="?section=<?= urlencode($section) ?>">All Days</a>
  </div>

  <?php if ($routines): ?>
    <table class="table table-bordered">
      <thead>
        <tr><th>Day</th><th>Time</th><th>Course</th><th>Teacher</th><th>Room</th></tr>
      </thead>
      <tbody>
      <?php foreach ($routines as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['day_of_week']) ?></td>
          <td><?= htmlspecialchars($r['start_time']) ?> - <?= htmlspecialchars($r['end_time']) ?></td>
          <td><?= htmlspecialchars($r['course_title']) ?></td>
          <td><?= htmlspecialchars($r['teacher_name']) ?></td>
          <td><?= htmlspecialchars($r['room_no']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="alert alert-info">No routines found<?= $day ? " for $day" : "" ?> for section <?= htmlspecialchars($section) ?>.</div>
  <?php endif; ?>

<?php else: ?>
  <div class="alert alert-secondary">Please select a section to view its routine.</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
