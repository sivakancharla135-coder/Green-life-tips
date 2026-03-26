<?php
// ============================================
// daily-tip.php - Daily Tip Page
// ============================================
session_start();
include 'config/db.php';
include 'components/header.php';

$stmt = $pdo->query("SELECT * FROM tips ORDER BY RAND() LIMIT 1");
$tip = $stmt->fetch();

if(!$tip) {
    $tip = ['title' => 'Stay Green!', 'content' => 'Check back tomorrow for a new eco tip!', 'category' => 'General'];
}
?>

<div style="text-align: center;">
    <h1 style="color: #2e7d32;">📅 Daily Eco Tip</h1>
    <p>Your daily dose of inspiration for a greener life</p>
</div>

<div class="card" style="max-width: 800px; margin: 2rem auto; text-align: center;">
    <span style="background: #2e7d32; color: white; padding: 8px 16px; border-radius: 25px; display: inline-block;">
        <?php echo htmlspecialchars($tip['category']); ?>
    </span>
    <h2 style="margin: 1rem 0;"><?php echo htmlspecialchars($tip['title']); ?></h2>
    <p style="font-size: 1.1rem; line-height: 1.6;"><?php echo htmlspecialchars($tip['content']); ?></p>
    <div style="margin-top: 2rem;">
        <a href="tips.php" class="btn btn-primary">View All Tips</a>
        <a href="daily-tip.php" class="btn btn-secondary">Get Another Tip</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; max-width: 800px; margin: 0 auto;">
    <div class="card" style="text-align: center;">
        <h3>💡 Share This Tip</h3>
        <p>Help spread awareness by sharing this tip with friends and family!</p>
        <button class="btn btn-primary" onclick="alert('Share feature coming soon!')">Share</button>
    </div>
    <div class="card" style="text-align: center;">
        <h3>📌 Save for Later</h3>
        <p>Bookmark this tip to remember it for your eco-journey.</p>
        <button class="btn btn-primary" onclick="alert('Saved!')">Save Tip</button>
    </div>
</div>

<?php include 'components/footer.php'; ?>