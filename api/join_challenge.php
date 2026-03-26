<?php
// ============================================
// api/join_challenge.php - Join Challenge API
// ============================================
session_start();
include '../config/db.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Please login first']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$challenge_id = $data['challenge_id'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM user_challenges WHERE user_id = ? AND challenge_id = ?");
$stmt->execute([$user_id, $challenge_id]);

if(!$stmt->fetch()) {
    $stmt = $pdo->prepare("INSERT INTO user_challenges (user_id, challenge_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $challenge_id]);
    echo json_encode(['success' => 'Joined successfully']);
} else {
    echo json_encode(['error' => 'Already joined']);
}
?>