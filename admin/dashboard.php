<?php
// ============================================
// admin/dashboard.php - Admin Dashboard
// ============================================
session_start();
include '../config/db.php';
include '../auth/auth_middleware.php';
require_admin();

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalTips = $pdo->query("SELECT COUNT(*) FROM tips")->fetchColumn();
$totalChallenges = $pdo->query("SELECT COUNT(*) FROM challenges")->fetchColumn();
$completedChallenges = $pdo->query("SELECT COUNT(*) FROM user_challenges WHERE status='completed'")->fetchColumn();

include '../components/header.php';
?>

<h1 style="color: #2e7d32;">👑 Admin Dashboard</h1>

<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2rem;">
    <div class="card" style="text-align: center;">
        <h2>👥</h2>
        <h3><?php echo $totalUsers; ?></h3>
        <p>Total Users</p>
    </div>
    <div class="card" style="text-align: center;">
        <h2>📝</h2>
        <h3><?php echo $totalTips; ?></h3>
        <p>Eco Tips</p>
    </div>
    <div class="card" style="text-align: center;">
        <h2>🏆</h2>
        <h3><?php echo $totalChallenges; ?></h3>
        <p>Challenges</p>
    </div>
    <div class="card" style="text-align: center;">
        <h2>✅</h2>
        <h3><?php echo $completedChallenges; ?></h3>
        <p>Completed</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <div class="card">
        <h2>➕ Add New Challenge</h2>
        <form method="POST" action="../api/add_challenge.php">
            <input type="text" name="title" placeholder="Challenge Title" required>
            <textarea name="description" rows="3" placeholder="Description" required></textarea>
            <input type="number" name="points" placeholder="Points" required>
            <input type="date" name="end_date" required>
            <button type="submit" class="btn btn-primary">Add Challenge</button>
        </form>
    </div>
    
    <div class="card">
        <h2>📊 Quick Actions</h2>
        <a href="manage_users.php" class="btn btn-primary" style="display: block; margin-bottom: 10px;">Manage Users</a>
        <a href="manage_tips.php" class="btn btn-primary" style="display: block; margin-bottom: 10px;">Manage Tips</a>
        <a href="manage_challenges.php" class="btn btn-primary" style="display: block;">Manage Challenges</a>
    </div>
</div>

<?php include '../components/footer.php'; ?>