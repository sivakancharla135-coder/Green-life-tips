<?php
// ============================================
// index.php - Premium Home Page
// ============================================
session_start();
include 'config/db.php';
include 'components/header.php';

// Get statistics
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$completedChallenges = $pdo->query("SELECT COUNT(*) FROM user_challenges WHERE status='completed'")->fetchColumn();
$totalPoints = $pdo->query("SELECT SUM(points) FROM users")->fetchColumn();
$totalTips = $pdo->query("SELECT COUNT(*) FROM tips")->fetchColumn();

// Calculate eco impact
$totalCO2Saved = $totalPoints * 5;
$totalWaterSaved = $totalPoints * 10;
$treesPlanted = floor($totalPoints / 10);

// Get recent activity for logged in users
$recentActivity = [];
if(isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("
        SELECT c.title, uc.completed_at 
        FROM user_challenges uc
        JOIN challenges c ON uc.challenge_id = c.id
        WHERE uc.user_id = ? AND uc.status = 'completed'
        ORDER BY uc.completed_at DESC
        LIMIT 3
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $recentActivity = $stmt->fetchAll();
}

// Get top 3 users by points
$stmt = $pdo->query("SELECT username, points FROM users ORDER BY points DESC LIMIT 3");
$topUsers = $stmt->fetchAll();

// Get random inspirational quote
$quotes = [
    "The Earth is what we all have in common. - Wendell Berry",
    "The greatest threat to our planet is the belief that someone else will save it. - Robert Swan",
    "We do not inherit the earth from our ancestors, we borrow it from our children. - Native American Proverb",
    "The environment is where we all meet; where we all have a mutual interest. - Lady Bird Johnson",
    "There is no such thing as 'away'. When we throw something away, it must go somewhere. - Annie Leonard",
    "The best time to plant a tree was 20 years ago. The second best time is now. - Chinese Proverb",
    "Small acts, when multiplied by millions of people, can transform the world. - Howard Zinn"
];
$randomQuote = $quotes[array_rand($quotes)];
?>

<style>
    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 50%, #4caf50 100%);
        border-radius: 30px;
        padding: 4rem 2rem;
        margin-bottom: 3rem;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 50px 50px;
        animation: moveBackground 30s linear infinite;
    }
    
    @keyframes moveBackground {
        0% { transform: translate(0, 0); }
        100% { transform: translate(50px, 50px); }
    }
    
    .hero-content {
        position: relative;
        z-index: 1;
    }
    
    .hero-title {
        color: white;
        font-size: 3.5rem;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    
    .hero-subtitle {
        color: rgba(255,255,255,0.9);
        font-size: 1.2rem;
        margin-bottom: 2rem;
    }
    
    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-hero {
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: bold;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-hero-primary {
        background: #ffd54f;
        color: #1b5e20;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    
    .btn-hero-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        background: #ffb74d;
    }
    
    .btn-hero-secondary {
        background: transparent;
        color: white;
        border: 2px solid white;
    }
    
    .btn-hero-secondary:hover {
        background: white;
        color: #2e7d32;
        transform: translateY(-3px);
    }
    
    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    
    .stat-card-premium {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card-premium::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #2e7d32, #ffd54f);
    }
    
    .stat-card-premium:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }
    
    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }
    
    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        color: #2e7d32;
        margin: 0.5rem 0;
    }
    
    .stat-label {
        color: #666;
        font-size: 0.9rem;
    }
    
    /* Feature Cards */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }
    
    .feature-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    
    .feature-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }
    
    .feature-title {
        color: #2e7d32;
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
    }
    
    .feature-desc {
        color: #666;
        line-height: 1.5;
    }
    
    /* Quote Section */
    .quote-section {
        background: linear-gradient(135deg, #f5f5f5, #e8f5e9);
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
    }
    
    .quote-text {
        font-size: 1.3rem;
        font-style: italic;
        color: #2e7d32;
        margin-bottom: 0.5rem;
    }
    
    .quote-author {
        color: #888;
        font-size: 0.9rem;
    }
    
    /* Activity Feed */
    .activity-feed {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    
    .activity-item {
        padding: 1rem 0;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .activity-item:last-child {
        border-bottom: none;
    }
    
    .activity-icon {
        font-size: 1.5rem;
    }
    
    .activity-content {
        flex: 1;
    }
    
    .activity-title {
        font-weight: bold;
        color: #2e7d32;
    }
    
    .activity-date {
        font-size: 0.8rem;
        color: #888;
    }
    
    /* Leaderboard */
    .leaderboard {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    
    .leaderboard-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.8rem 0;
        border-bottom: 1px solid #eee;
    }
    
    .rank {
        font-size: 1.2rem;
        font-weight: bold;
        width: 40px;
        color: #ffd54f;
    }
    
    .rank-1 { color: #ffd700; }
    .rank-2 { color: #c0c0c0; }
    .rank-3 { color: #cd7f32; }
    
    .user-name {
        flex: 1;
        font-weight: 500;
    }
    
    .user-points {
        color: #2e7d32;
        font-weight: bold;
    }
    
    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #2e7d32, #1b5e20);
        border-radius: 20px;
        padding: 3rem;
        text-align: center;
        margin-top: 2rem;
    }
    
    .cta-title {
        color: white;
        font-size: 2rem;
        margin-bottom: 1rem;
    }
    
    .cta-text {
        color: rgba(255,255,255,0.9);
        margin-bottom: 1.5rem;
    }
    
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2rem;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .features-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Hero Section -->
<div class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">🌱 Welcome to EcoProject</h1>
        <p class="hero-subtitle">Join a community of eco-warriors making a real difference for our planet</p>
        <div class="hero-buttons">
            <a href="tips.php" class="btn-hero btn-hero-primary">Start Your Green Journey</a>
            <a href="challenge.php" class="btn-hero btn-hero-secondary">Join a Challenge</a>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="auth/register.php" class="btn-hero btn-hero-secondary">Sign Up Free</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Impact Statistics -->
<div class="stats-grid">
    <div class="stat-card-premium">
        <div class="stat-icon">👥</div>
        <div class="stat-number"><?php echo number_format($userCount); ?></div>
        <div class="stat-label">Active Members</div>
    </div>
    <div class="stat-card-premium">
        <div class="stat-icon">✅</div>
        <div class="stat-number"><?php echo number_format($completedChallenges); ?></div>
        <div class="stat-label">Challenges Completed</div>
    </div>
    <div class="stat-card-premium">
        <div class="stat-icon">🌍</div>
        <div class="stat-number"><?php echo number_format($totalCO2Saved); ?> kg</div>
        <div class="stat-label">CO₂ Saved</div>
    </div>
    <div class="stat-card-premium">
        <div class="stat-icon">💧</div>
        <div class="stat-number"><?php echo number_format($totalWaterSaved); ?> L</div>
        <div class="stat-label">Water Saved</div>
    </div>
    <div class="stat-card-premium">
        <div class="stat-icon">🌳</div>
        <div class="stat-number"><?php echo number_format($treesPlanted); ?></div>
        <div class="stat-label">Trees Equivalent</div>
    </div>
    <div class="stat-card-premium">
        <div class="stat-icon">📝</div>
        <div class="stat-number"><?php echo number_format($totalTips); ?></div>
        <div class="stat-label">Eco Tips</div>
    </div>
</div>

<!-- Main Content Grid -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 3rem;">
    <!-- Left Column -->
    <div>
        <!-- Daily Tip Section -->
        <div class="feature-card" style="text-align: left; margin-bottom: 2rem;">
            <h2 style="color: #2e7d32; margin-bottom: 1rem;">🌿 Daily Eco Tip</h2>
            <?php
            $stmt = $pdo->query("SELECT * FROM tips ORDER BY RAND() LIMIT 1");
            $tip = $stmt->fetch();
            if($tip): ?>
                <h3 style="color: #ff9800; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($tip['title']); ?></h3>
                <p style="color: #666; line-height: 1.6;"><?php echo htmlspecialchars($tip['content']); ?></p>
                <a href="daily-tip.php" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">Read More →</a>
            <?php endif; ?>
        </div>
        
        <!-- Active Challenges -->
        <div class="feature-card" style="text-align: left;">
            <h2 style="color: #2e7d32; margin-bottom: 1rem;">🏆 Active Challenges</h2>
            <?php
            $stmt = $pdo->query("SELECT * FROM challenges WHERE end_date >= CURDATE() OR end_date IS NULL LIMIT 3");
            $challenges = $stmt->fetchAll();
            if(count($challenges) > 0):
                foreach($challenges as $challenge): ?>
                    <div style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #eee;">
                        <strong style="font-size: 1rem; color: #2e7d32;"><?php echo htmlspecialchars($challenge['title']); ?></strong>
                        <p style="color: #666; margin: 0.5rem 0;"><?php echo htmlspecialchars(substr($challenge['description'], 0, 100)); ?>...</p>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="background: #ffd54f; padding: 3px 10px; border-radius: 20px; font-size: 0.8rem;">+<?php echo $challenge['points']; ?> pts</span>
                            <a href="challenge.php" class="btn btn-secondary" style="padding: 5px 15px; font-size: 0.8rem;">Join Now →</a>
                        </div>
                    </div>
                <?php endforeach;
            else: ?>
                <p>No active challenges at the moment. Check back soon!</p>
            <?php endif; ?>
            <a href="challenge.php" style="color: #2e7d32; text-decoration: none; font-weight: bold;">View All Challenges →</a>
        </div>
    </div>
    
    <!-- Right Column -->
    <div>
        <!-- User Welcome / Login Prompt -->
        <?php if(isset($_SESSION['user_id'])): 
            $stmt = $pdo->prepare("SELECT username, points FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $currentUser = $stmt->fetch();
        ?>
            <div class="activity-feed" style="margin-bottom: 2rem;">
                <h3 style="color: #2e7d32; margin-bottom: 1rem;">👋 Welcome back, <?php echo htmlspecialchars($currentUser['username']); ?>!</h3>
                <div style="background: #e8f5e9; border-radius: 15px; padding: 1rem; text-align: center;">
                    <div style="font-size: 2rem; font-weight: bold; color: #2e7d32;"><?php echo $currentUser['points']; ?></div>
                    <div>Total Eco Points</div>
                    <div style="margin-top: 0.5rem;">
                        <a href="dashboard.php" class="btn btn-primary" style="padding: 5px 15px; font-size: 0.9rem;">Go to Dashboard</a>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <?php if(count($recentActivity) > 0): ?>
                <div class="activity-feed">
                    <h3 style="color: #2e7d32; margin-bottom: 1rem;">📅 Your Recent Activity</h3>
                    <?php foreach($recentActivity as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-icon">✅</div>
                            <div class="activity-content">
                                <div class="activity-title"><?php echo htmlspecialchars($activity['title']); ?></div>
                                <div class="activity-date">Completed on <?php echo date('M d, Y', strtotime($activity['completed_at'])); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="activity-feed" style="margin-bottom: 2rem; text-align: center;">
                <h3 style="color: #2e7d32;">🌟 Join Our Community!</h3>
                <p style="color: #666; margin: 1rem 0;">Create an account to track your progress, earn points, and make a real impact!</p>
                <a href="auth/register.php" class="btn btn-primary">Sign Up Now</a>
                <div style="margin-top: 1rem;">
                    <a href="auth/login.php" style="color: #2e7d32;">Already have an account? Login →</a>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Leaderboard -->
        <div class="leaderboard">
            <h3 style="color: #2e7d32; margin-bottom: 1rem;">🏅 Top Eco Warriors</h3>
            <?php if(count($topUsers) > 0): ?>
                <?php foreach($topUsers as $index => $user): ?>
                    <div class="leaderboard-item">
                        <div class="rank rank-<?php echo $index + 1; ?>">
                            <?php echo ['🥇', '🥈', '🥉'][$index] ?? $index + 1; ?>
                        </div>
                        <div class="user-name"><?php echo htmlspecialchars($user['username']); ?></div>
                        <div class="user-points"><?php echo $user['points']; ?> pts</div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No users yet. Be the first!</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Features Section -->
<h2 style="text-align: center; color: #2e7d32; margin-bottom: 2rem;">Why Join EcoProject?</h2>
<div class="features-grid">
    <div class="feature-card">
        <div class="feature-icon">♻️</div>
        <h3 class="feature-title">Reduce Waste</h3>
        <p class="feature-desc">Learn sustainable practices to minimize waste and protect our environment.</p>
    </div>
    <div class="feature-card">
        <div class="feature-icon">💧</div>
        <h3 class="feature-title">Save Water</h3>
        <p class="feature-desc">Discover water conservation techniques that make a real difference.</p>
    </div>
    <div class="feature-card">
        <div class="feature-icon">🌳</div>
        <h3 class="feature-title">Plant Trees</h3>
        <p class="feature-desc">Contribute to reforestation efforts and combat climate change.</p>
    </div>
    <div class="feature-card">
        <div class="feature-icon">⚡</div>
        <h3 class="feature-title">Save Energy</h3>
        <p class="feature-desc">Reduce your carbon footprint with energy-efficient practices.</p>
    </div>
    <div class="feature-card">
        <div class="feature-icon">🏆</div>
        <h3 class="feature-title">Earn Rewards</h3>
        <p class="feature-desc">Complete challenges and earn points to become an Eco Warrior.</p>
    </div>
    <div class="feature-card">
        <div class="feature-icon">👥</div>
        <h3 class="feature-title">Join Community</h3>
        <p class="feature-desc">Connect with like-minded individuals passionate about sustainability.</p>
    </div>
</div>

<!-- Inspirational Quote -->
<div class="quote-section">
    <div class="quote-text">"<?php echo $randomQuote; ?>"</div>
</div>

<!-- Latest Tips Preview -->
<div style="margin-bottom: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="color: #2e7d32;">📚 Latest Eco Tips</h2>
        <a href="tips.php" style="color: #2e7d32;">View All →</a>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
        <?php
        $stmt = $pdo->query("SELECT * FROM tips ORDER BY created_at DESC LIMIT 3");
        $latestTips = $stmt->fetchAll();
        foreach($latestTips as $tip): ?>
            <div class="feature-card" style="text-align: left;">
                <span style="background: #e8f5e9; padding: 3px 10px; border-radius: 20px; font-size: 0.7rem;"><?php echo htmlspecialchars($tip['category']); ?></span>
                <h3 style="margin: 0.5rem 0; color: #2e7d32;"><?php echo htmlspecialchars($tip['title']); ?></h3>
                <p style="color: #666;"><?php echo htmlspecialchars(substr($tip['content'], 0, 80)); ?>...</p>
                <a href="daily-tip.php" style="color: #ff9800; text-decoration: none;">Read more →</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Call to Action -->
<div class="cta-section">
    <h2 class="cta-title">Ready to Make a Difference?</h2>
    <p class="cta-text">Join thousands of eco-warriors who are already making an impact on our planet.</p>
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="challenge.php" class="btn-hero btn-hero-primary">Start a New Challenge</a>
    <?php else: ?>
        <a href="auth/register.php" class="btn-hero btn-hero-primary">Join the Movement</a>
    <?php endif; ?>
</div>

<?php include 'components/footer.php'; ?>