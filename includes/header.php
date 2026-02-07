<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>DIU Routine Master {Tanmoy Paul}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/diu-routine-master/assets/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="/diu-routine-master/public/index.php">DIU Routine Master {Tanmoy Paul}</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if (!empty($_SESSION['admin_id'])): ?> 
          <li class="nav-item"><a class="nav-link" href="/diu-routine-master/public/admin/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="/diu-routine-master/public/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/diu-routine-master/public/login.php">Admin Login</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="/diu-routine-master/public/view_section.php">Student View</a></li>
        <li class="nav-item"><a class="nav-link" href="/diu-routine-master/public/view_teacher.php">Teacher View</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">