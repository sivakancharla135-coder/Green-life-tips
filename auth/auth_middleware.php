<?php
// ============================================
// auth/auth_middleware.php - Authentication Middleware
// ============================================
function require_login() {
    if(!isset($_SESSION['user_id'])) {
        header('Location: auth/login.php');
        exit;
    }
}

function require_admin() {
    if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
        header('Location: ../index.php');
        exit;
    }
}
?>