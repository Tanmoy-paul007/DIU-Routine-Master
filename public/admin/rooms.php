<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../../includes/db.php';

if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $pdo->prepare("DELETE FROM rooms WHERE room_id = ?")->execute([$id]);
    header('Location: rooms.php');
    exit;
}

$rooms = $pdo->query("SELECT * FROM rooms ORDER BY room_id")->fetchAll();
require_once __DIR__ . '/../../includes/header.php';
?>
<h3>Rooms</h3>
<a href="room_form.php" class="btn btn-success mb-2">Add Room</a>
<table class="table table-bordered">
<thead><tr><th>#</th><th>Room No</th><th>Action</th></tr></thead>
<tbody>
<?php foreach ($rooms as $r): ?>
<tr>
  <td><?= $r['room_id'] ?></td>
  <td><?= htmlspecialchars($r['room_no']) ?></td>
  <td>
    <a class="btn btn-sm btn-primary" href="room_form.php?id=<?= $r['room_id'] ?>">Edit</a>
    <a class="btn btn-sm btn-danger" href="rooms.php?delete_id=<?= $r['room_id'] ?>" onclick="return confirm('Delete?')">Delete</a>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<a href="dashboard.php" class="btn btn-secondary">Back</a>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
