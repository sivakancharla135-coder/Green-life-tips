<?php
// ============================================
// api/stats.php - Get Statistics API
// ============================================
include '../config/db.php';

header('Content-Type: application/json');

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalTips = $pdo->query("SELECT COUNT(*) FROM tips")->fetchColumn();
$totalChallenges = $pdo->query("SELECT COUNT(*) FROM challenges")->fetchColumn();
$completedChallenges = $pdo->query("SELECT COUNT(*) FROM user_challenges WHERE status='completed'")->fetchColumn();
$totalPoints = $pdo->query("SELECT SUM(points) FROM users")->fetchColumn();

echo json_encode([
    'total_users' => $totalUsers,
    'total_tips' => $totalTips,
    'total_challenges' => $totalChallenges,
    'completed_challenges' => $completedChallenges,
    'total_points' => $totalPoints
]);
?>