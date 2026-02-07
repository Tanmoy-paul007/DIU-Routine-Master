<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../../includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$room_no = '';
$errors = [];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM rooms WHERE room_id = ?");
    $stmt->execute([$id]);
    $room = $stmt->fetch();
    if ($room) $room_no = $room['room_no'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_no = trim($_POST['room_no'] ?? '');
    if (!$room_no) $errors[] = "Room number required";

    if (empty($errors)) {
        if ($id) {
            $pdo->prepare("UPDATE rooms SET room_no = ? WHERE room_id = ?")->execute([$room_no, $id]);
        } else {
            $pdo->prepare("INSERT INTO rooms (room_no) VALUES (?)")->execute([$room_no]);
        }
        header('Location: rooms.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>
<h3><?= $id ? "Edit Room" : "Add Room" ?></h3>
<?php foreach ($errors as $e) echo "<div class='alert alert-danger'>" . htmlspecialchars($e) . "</div>"; ?>
<form method="post">
  <div class="mb-2"><input name="room_no" class="form-control" placeholder="Room No (e.g., R101, LAB1)" value="<?= htmlspecialchars($room_no) ?>"></div>
  <button class="btn btn-primary"><?= $id ? "Update" : "Add" ?></button>
  <a class="btn btn-secondary" href="rooms.php">Back</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
