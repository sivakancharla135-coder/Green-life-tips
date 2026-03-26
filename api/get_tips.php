<?php
// ============================================
// api/get_tips.php - Get Tips API
// ============================================
include '../config/db.php';

header('Content-Type: application/json');

$stmt = $pdo->query("SELECT * FROM tips ORDER BY created_at DESC");
$tips = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($tips);
?>