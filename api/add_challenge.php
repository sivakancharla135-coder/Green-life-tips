<?php
// ============================================
// api/add_challenge.php - Add Challenge API
// ============================================
session_start();
include '../config/db.php';
include '../auth/auth_middleware.php';

if($_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $points = intval($_POST['points']);
    $end_date = $_POST['end_date'];
    
    $stmt = $pdo->prepare("INSERT INTO challenges (title, description, points, end_date) VALUES (?, ?, ?, ?)");
    if($stmt->execute([$title, $description, $points, $end_date])) {
        header('Location: ../admin/manage_challenges.php?success=1');
    } else {
        header('Location: ../admin/manage_challenges.php?error=1');
    }
    exit;
}