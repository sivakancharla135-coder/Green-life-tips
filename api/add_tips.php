<?php
// ============================================
// api/add_tips.php - Add Tip API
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
    $content = trim($_POST['content']);
    $category = trim($_POST['category']);
    
    $stmt = $pdo->prepare("INSERT INTO tips (title, content, category) VALUES (?, ?, ?)");
    if($stmt->execute([$title, $content, $category])) {
        header('Location: ../tips.php?success=1');
    } else {
        header('Location: ../tips.php?error=1');
    }
    exit;
}