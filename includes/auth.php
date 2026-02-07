<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireAdmin() {
    if (empty($_SESSION['admin_id'])) {
        // admin login is at ../login.php relative to admin pages
        header('Location: ../login.php');
        exit;
    }
}
