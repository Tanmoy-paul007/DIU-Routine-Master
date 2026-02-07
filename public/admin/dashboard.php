<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../../includes/header.php';
?>
<h3>Admin Dashboard</h3>
<div class="row">
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Teachers</h5>
        <p><a href="teachers.php" class="btn btn-sm btn-primary">Manage</a></p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Courses</h5>
        <p><a href="courses.php" class="btn btn-sm btn-primary">Manage</a></p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Rooms</h5>
        <p><a href="rooms.php" class="btn btn-sm btn-primary">Manage</a></p>
      </div>
    </div>
  </div>
</div>

<div class="mt-3">
  <a href="schedule.php" class="btn btn-success">Create Schedule</a>
  <a href="schedule_list.php" class="btn btn-secondary">View Schedules</a>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
