<?php
// ============================================
// api/get_challenges.php - Get Challenges API
// ============================================
include '../config/db.php';

header('Content-Type: application/json');

$stmt = $pdo->query("SELECT * FROM challenges WHERE end_date >= CURDATE() ORDER BY created_at DESC");
$challenges = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($challenges);
?>