<?php
// ============================================
// api/complete_challenge.php - Complete Challenge API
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

$stmt = $pdo->prepare("UPDATE user_challenges SET status = 'completed', completed_at = NOW() WHERE user_id = ? AND challenge_id = ? AND status = 'joined'");
$stmt->execute([$user_id, $challenge_id]);

if($stmt->rowCount() > 0) {
    $stmt = $pdo->prepare("SELECT points FROM challenges WHERE id = ?");
    $stmt->execute([$challenge_id]);
    $points = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("UPDATE users SET points = points + ? WHERE id = ?");
    $stmt->execute([$points, $user_id]);
    
    echo json_encode(['success' => 'Challenge completed! You earned ' . $points . ' points']);
} else {
    echo json_encode(['error' => 'Challenge not found or already completed']);
}
?>