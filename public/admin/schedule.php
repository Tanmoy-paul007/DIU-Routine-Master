<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../../includes/db.php';

$errors = [];

// Fetch lists for dropdowns
$courses = $pdo->query("SELECT * FROM courses ORDER BY course_title")->fetchAll();
$teachers = $pdo->query("SELECT * FROM teachers ORDER BY name")->fetchAll();
$rooms = $pdo->query("SELECT * FROM rooms ORDER BY room_no")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = (int)($_POST['course_id'] ?? 0);
    $teacher_id = (int)($_POST['teacher_id'] ?? 0);
    $section = trim($_POST['section'] ?? '');
    $room_id = (int)($_POST['room_id'] ?? 0);
    $day = $_POST['day_of_week'] ?? '';
    $start = $_POST['start_time'] ?? '';
    $end = $_POST['end_time'] ?? '';

    // validation
    if (!$course_id || !$teacher_id || !$section || !$room_id || !$day || !$start || !$end) {
        $errors[] = "All fields are required";
    } elseif ($start >= $end) {
        $errors[] = "Start time must be before end time";
    }

    // get room_no from rooms table
    $room_no = '';
    if ($room_id) {
        $stmt = $pdo->prepare("SELECT room_no FROM rooms WHERE room_id = ?");
        $stmt->execute([$room_id]);
        $row = $stmt->fetch();
        $room_no = $row ? $row['room_no'] : '';
    }

    if (empty($errors)) {
        // conflict check: same teacher or same room overlap on same day
        $sql = "SELECT COUNT(*) FROM routine r
                WHERE r.day_of_week = ?
                  AND (? < r.end_time AND ? > r.start_time)
                  AND (r.teacher_id = ? OR r.room_no = ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$day, $start, $end, $teacher_id, $room_no]);
        $count = (int)$stmt->fetchColumn();

        if ($count > 0) {
            $errors[] = "Scheduling conflict: teacher or room already booked for overlapping time on $day.";
        } else {
            // insert
            $ins = $pdo->prepare("INSERT INTO routine (course_id, teacher_id, section, room_no, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $ins->execute([$course_id, $teacher_id, $section, $room_no, $day, $start, $end]);
            header('Location: schedule_list.php?success=1');
            exit;
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>
<h3>Create Schedule</h3>
<?php foreach ($errors as $e) echo "<div class='alert alert-danger'>" . htmlspecialchars($e) . "</div>"; ?>
<form method="post">
  <div class="mb-2">
    <select name="course_id" class="form-control" required>
      <option value="">Select Course</option>
      <?php foreach ($courses as $c): ?>
        <option value="<?= $c['course_id'] ?>"><?= htmlspecialchars($c['course_code'] . ' - ' . $c['course_title']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-2">
    <select name="teacher_id" class="form-control" required>
      <option value="">Select Teacher</option>
      <?php foreach ($teachers as $t): ?>
        <option value="<?= $t['teacher_id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-2"><input name="section" class="form-control" placeholder="Section (e.g., A)" required></div>
  <div class="mb-2">
    <select name="room_id" class="form-control" required>
      <option value="">Select Room</option>
      <?php foreach ($rooms as $r): ?>
        <option value="<?= $r['room_id'] ?>"><?= htmlspecialchars($r['room_no']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-2">
    <select name="day_of_week" class="form-control" required>
      <option value="">Select Day</option>
      <?php foreach (['Sat','Sun','Mon','Tue','Wed','Thu','Fri'] as $d): ?>
        <option value="<?= $d ?>"><?= $d ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-2"><input type="time" name="start_time" class="form-control" required></div>
  <div class="mb-2"><input type="time" name="end_time" class="form-control" required></div>
  <button class="btn btn-primary">Add Schedule</button>
  <a class="btn btn-secondary" href="schedule_list.php">Back</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
