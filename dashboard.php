<?php
// ============================================
// dashboard.php - Premium User Dashboard (Fixed - No Category Column)
// ============================================
session_start();
include 'config/db.php';
include 'auth/auth_middleware.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get user's completed challenges with duplicate prevention
$stmt = $pdo->prepare("
    SELECT DISTINCT c.*, uc.completed_at 
    FROM user_challenges uc 
    JOIN challenges c ON uc.challenge_id = c.id 
    WHERE uc.user_id = ? AND uc.status = 'completed'
    ORDER BY uc.completed_at DESC
");
$stmt->execute([$user_id]);
$completed = $stmt->fetchAll();

// Get user's active challenges with duplicate prevention
$stmt = $pdo->prepare("
    SELECT DISTINCT c.*, uc.joined_at 
    FROM user_challenges uc 
    JOIN challenges c ON uc.challenge_id = c.id 
    WHERE uc.user_id = ? AND uc.status = 'joined'
    ORDER BY uc.joined_at DESC
");
$stmt->execute([$user_id]);
$active = $stmt->fetchAll();

// Get total unique challenges completed
$stmt = $pdo->prepare("
    SELECT COUNT(DISTINCT challenge_id) as unique_count 
    FROM user_challenges 
    WHERE user_id = ? AND status = 'completed'
");
$stmt->execute([$user_id]);
$uniqueCompleted = $stmt->fetch()['unique_count'];

// Get weekly activity data
$stmt = $pdo->prepare("
    SELECT 
        DATE(completed_at) as completion_date,
        COUNT(*) as daily_count
    FROM user_challenges 
    WHERE user_id = ? AND status = 'completed' 
        AND completed_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(completed_at)
    ORDER BY completion_date ASC
");
$stmt->execute([$user_id]);
$weeklyActivity = $stmt->fetchAll();

// Get monthly activity data
$stmt = $pdo->prepare("
    SELECT 
        DATE_FORMAT(completed_at, '%Y-%m') as month,
        COUNT(*) as monthly_count
    FROM user_challenges 
    WHERE user_id = ? AND status = 'completed' 
        AND completed_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(completed_at, '%Y-%m')
    ORDER BY month ASC
");
$stmt->execute([$user_id]);
$monthlyActivity = $stmt->fetchAll();

// Get achievement badges based on points (without emojis in text)
$badges = [];
if($user['points'] >= 10) $badges[] = ['name' => 'Eco Beginner', 'icon' => '🌱', 'color' => '#8bc34a'];
if($user['points'] >= 50) $badges[] = ['name' => 'Green Warrior', 'icon' => '💪', 'color' => '#4caf50'];
if($user['points'] >= 100) $badges[] = ['name' => 'Earth Protector', 'icon' => '🛡️', 'color' => '#2e7d32'];
if($user['points'] >= 250) $badges[] = ['name' => 'Sustainability Master', 'icon' => '👑', 'color' => '#1b5e20'];
if($uniqueCompleted >= 5) $badges[] = ['name' => 'Challenge Champion', 'icon' => '🏆', 'color' => '#ffd54f'];
if($user['points'] >= 500) $badges[] = ['name' => 'Eco Legend', 'icon' => '🌟', 'color' => '#ffb74d'];

// Get recommended challenges (not yet joined)
$stmt = $pdo->prepare("
    SELECT c.* 
    FROM challenges c 
    WHERE c.id NOT IN (
        SELECT challenge_id 
        FROM user_challenges 
        WHERE user_id = ?
    ) AND (c.end_date >= CURDATE() OR c.end_date IS NULL)
    ORDER BY RAND() 
    LIMIT 3
");
$stmt->execute([$user_id]);
$recommended = $stmt->fetchAll();

// Get recent achievements (last 30 days)
$stmt = $pdo->prepare("
    SELECT c.title, uc.completed_at 
    FROM user_challenges uc
    JOIN challenges c ON uc.challenge_id = c.id
    WHERE uc.user_id = ? AND uc.status = 'completed'
        AND uc.completed_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    ORDER BY uc.completed_at DESC
    LIMIT 5
");
$stmt->execute([$user_id]);
$recentAchievements = $stmt->fetchAll();

// Calculate eco impact
$totalCO2Saved = $user['points'] * 5;
$totalWaterSaved = $user['points'] * 10;
$treesEquivalent = floor($user['points'] / 10);
$energySaved = $user['points'] * 2;

// Calculate next level progress
$progressToNext = $user['points'] % 100;
$level = floor($user['points'] / 100) + 1;
$pointsToNextLevel = 100 - $progressToNext;

// Calculate streaks (count of days with at least one completion)
$stmt = $pdo->prepare("
    SELECT COUNT(DISTINCT DATE(completed_at)) as streak
    FROM user_challenges
    WHERE user_id = ? AND status = 'completed'
");
$stmt->execute([$user_id]);
$currentStreak = $stmt->fetch()['streak'] ?? 0;

// Calculate rank
$stmt = $pdo->prepare("
    SELECT COUNT(*) + 1 as rank
    FROM users
    WHERE points > ?
");
$stmt->execute([$user['points']]);
$userRank = $stmt->fetch()['rank'];

include 'components/header.php';
?>

<style>
    /* Premium Dashboard Styles */
    .dashboard-hero {
        background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 50%, #4caf50 100%);
        border-radius: 30px;
        padding: 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    
    .dashboard-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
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
    
    .welcome-title {
        color: white;
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }
    
    .welcome-subtitle {
        color: rgba(255,255,255,0.9);
        font-size: 1rem;
    }
    
    .stats-premium-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-premium-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .stat-premium-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #2e7d32, #ffd54f);
    }
    
    .stat-premium-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }
    
    .stat-icon {
        font-size: 2rem;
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
        font-size: 0.85rem;
    }
    
    .badge-premium-container {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: 1rem;
    }
    
    .badge-premium-item {
        background: linear-gradient(135deg, #f5f5f5, #e8f5e9);
        padding: 0.6rem 1.2rem;
        border-radius: 30px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }
    
    .badge-premium-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .progress-premium {
        background: #e0e0e0;
        border-radius: 10px;
        height: 8px;
        overflow: hidden;
        margin: 1rem 0;
    }
    
    .progress-fill-premium {
        background: linear-gradient(90deg, #2e7d32, #4caf50);
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
        position: relative;
        overflow: hidden;
    }
    
    .progress-fill-premium::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        animation: shimmer 1.5s infinite;
    }
    
    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }
    
    .activity-chart-premium {
        display: flex;
        justify-content: space-around;
        align-items: flex-end;
        height: 180px;
        margin-top: 1rem;
    }
    
    .activity-bar-premium {
        flex: 1;
        margin: 0 5px;
        text-align: center;
    }
    
    .bar-premium {
        background: linear-gradient(180deg, #2e7d32, #4caf50);
        border-radius: 8px 8px 0 0;
        transition: height 0.5s ease;
        min-height: 2px;
        position: relative;
        cursor: pointer;
    }
    
    .bar-premium:hover {
        opacity: 0.8;
    }
    
    .bar-label-premium {
        margin-top: 0.5rem;
        font-size: 0.7rem;
        color: #666;
    }
    
    .card-premium {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
    }
    
    .card-premium:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e8f5e9;
    }
    
    .card-title {
        color: #2e7d32;
        font-size: 1.3rem;
        font-weight: bold;
        margin: 0;
    }
    
    .card-badge {
        background: #ffd54f;
        color: #1b5e20;
        padding: 0.2rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: bold;
    }
    
    .challenge-item {
        border-bottom: 1px solid #f0f0f0;
        padding: 1rem 0;
        transition: all 0.3s ease;
    }
    
    .challenge-item:hover {
        background: #f9f9f9;
        padding-left: 0.5rem;
    }
    
    .challenge-title {
        font-size: 1rem;
        font-weight: 600;
        color: #333;
        margin: 0 0 0.3rem 0;
    }
    
    .challenge-description {
        color: #666;
        font-size: 0.85rem;
        margin: 0.3rem 0;
    }
    
    .impact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-top: 1rem;
    }
    
    .impact-item {
        text-align: center;
        padding: 1rem;
        background: #f9f9f9;
        border-radius: 15px;
        transition: all 0.3s ease;
    }
    
    .impact-item:hover {
        background: #e8f5e9;
        transform: scale(1.02);
    }
    
    .impact-number {
        font-size: 1.8rem;
        font-weight: bold;
        color: #2e7d32;
        margin: 0.5rem 0;
    }
    
    .rank-card {
        background: linear-gradient(135deg, #fff8e1, #ffecb3);
        border-left: 4px solid #ffd54f;
    }
    
    .streak-card {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        border-left: 4px solid #2e7d32;
    }
    
    .btn-premium {
        display: inline-block;
        padding: 10px 24px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    
    .btn-primary-premium {
        background: #2e7d32;
        color: white;
    }
    
    .btn-primary-premium:hover {
        background: #1b5e20;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .btn-secondary-premium {
        background: #ffd54f;
        color: #1b5e20;
    }
    
    .btn-secondary-premium:hover {
        background: #ffb74d;
        transform: translateY(-2px);
    }
    
    @media (max-width: 768px) {
        .stats-premium-grid {
            grid-template-columns: 1fr;
        }
        
        .impact-grid {
            grid-template-columns: 1fr;
        }
        
        .welcome-title {
            font-size: 1.5rem;
        }
    }
</style>

<!-- Hero Section -->
<div class="dashboard-hero">
    <div class="hero-content">
        <h1 class="welcome-title">Welcome, <?php echo htmlspecialchars($user['username']); ?></h1>
        <p class="welcome-subtitle">Track your eco-journey and see your impact on the planet</p>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-premium-grid">
    <div class="stat-premium-card">
        <div class="stat-icon">🏆</div>
        <div class="stat-number"><?php echo number_format($user['points']); ?></div>
        <div class="stat-label">Total Eco Points</div>
        <div class="progress-premium">
            <div class="progress-fill-premium" style="width: <?php echo $progressToNext; ?>%"></div>
        </div>
        <div class="stat-label"><?php echo $progressToNext; ?>/100 to Level <?php echo $level + 1; ?></div>
    </div>
    
    <div class="stat-premium-card">
        <div class="stat-icon">✅</div>
        <div class="stat-number"><?php echo count($completed); ?></div>
        <div class="stat-label">Total Challenges Completed</div>
        <div class="stat-label" style="margin-top: 0.5rem;"><?php echo $uniqueCompleted; ?> unique challenges</div>
    </div>
    
    <div class="stat-premium-card">
        <div class="stat-icon">⚡</div>
        <div class="stat-number"><?php echo count($active); ?></div>
        <div class="stat-label">Active Challenges</div>
        <div class="stat-label" style="margin-top: 0.5rem;">Complete them to earn more points</div>
    </div>
    
    <div class="stat-premium-card rank-card">
        <div class="stat-icon">📊</div>
        <div class="stat-number">#<?php echo $userRank; ?></div>
        <div class="stat-label">Global Ranking</div>
        <div class="stat-label" style="margin-top: 0.5rem;">Among <?php echo $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(); ?> members</div>
    </div>
</div>

<!-- Achievement Badges -->
<?php if(count($badges) > 0): ?>
<div class="card-premium">
    <div class="card-header">
        <h2 class="card-title">Your Achievements</h2>
        <span class="card-badge"><?php echo count($badges); ?> Badges</span>
    </div>
    <div class="badge-premium-container">
        <?php foreach($badges as $badge): ?>
            <div class="badge-premium-item">
                <span><?php echo $badge['icon']; ?></span>
                <span><?php echo $badge['name']; ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Active Challenges Section -->
<?php if(count($active) > 0): ?>
    <div class="card-premium">
        <div class="card-header">
            <h2 class="card-title">Active Challenges</h2>
            <span class="card-badge"><?php echo count($active); ?> In Progress</span>
        </div>
        <div>
            <?php foreach($active as $challenge): ?>
                <div class="challenge-item">
                    <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap;">
                        <div style="flex: 1;">
                            <h3 class="challenge-title"><?php echo htmlspecialchars($challenge['title']); ?></h3>
                            <p class="challenge-description"><?php echo htmlspecialchars($challenge['description']); ?></p>
                            <small style="color: #888;">Joined: <?php echo date('M d, Y', strtotime($challenge['joined_at'])); ?></small>
                        </div>
                        <div style="margin-left: 1rem;">
                            <a href="challenge.php?complete=<?php echo $challenge['id']; ?>" class="btn-premium btn-primary-premium">Complete</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Activity Charts Row -->
<div class="stats-premium-grid">
    <!-- Weekly Activity Chart -->
    <div class="stat-premium-card">
        <h3 style="margin-bottom: 1rem; color: #2e7d32;">Weekly Activity</h3>
        <div class="activity-chart-premium">
            <?php
            $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
            $activityMap = [];
            foreach($weeklyActivity as $activity) {
                $dayOfWeek = date('N', strtotime($activity['completion_date']));
                $activityMap[$dayOfWeek] = $activity['daily_count'];
            }
            $maxCount = max(array_merge($activityMap, [1]));
            foreach($days as $index => $day):
                $dayNum = $index + 1;
                $count = isset($activityMap[$dayNum]) ? $activityMap[$dayNum] : 0;
                $height = ($count / $maxCount) * 130;
            ?>
                <div class="activity-bar-premium">
                    <div class="bar-premium" style="height: <?php echo max($height, 4); ?>px;"></div>
                    <div class="bar-label-premium"><?php echo $day; ?></div>
                    <div class="bar-label-premium" style="font-size: 0.6rem;"><?php echo $count; ?></div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if(count($weeklyActivity) == 0): ?>
            <p style="text-align: center; color: #888; margin-top: 1rem;">Complete challenges to see activity</p>
        <?php endif; ?>
    </div>
    
    <!-- Challenge Stats Summary -->
    <div class="stat-premium-card">
        <h3 style="margin-bottom: 1rem; color: #2e7d32;">Challenge Summary</h3>
        <?php
        $totalChallengesCount = count($completed) + count($active);
        $completionRate = $totalChallengesCount > 0 ? round((count($completed) / $totalChallengesCount) * 100) : 0;
        ?>
        <div style="margin-bottom: 1rem;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.3rem;">
                <span>Completion Rate</span>
                <span style="font-weight: bold; color: #2e7d32;"><?php echo $completionRate; ?>%</span>
            </div>
            <div class="progress-premium">
                <div class="progress-fill-premium" style="width: <?php echo $completionRate; ?>%"></div>
            </div>
        </div>
        <div style="display: flex; justify-content: space-around; margin-top: 1rem;">
            <div style="text-align: center;">
                <div style="font-size: 1.8rem; font-weight: bold; color: #2e7d32;"><?php echo count($completed); ?></div>
                <div style="font-size: 0.8rem; color: #666;">Completed</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 1.8rem; font-weight: bold; color: #ff9800;"><?php echo count($active); ?></div>
                <div style="font-size: 0.8rem; color: #666;">In Progress</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 1.8rem; font-weight: bold; color: #4caf50;"><?php echo $user['points']; ?></div>
                <div style="font-size: 0.8rem; color: #666;">Total Points</div>
            </div>
        </div>
    </div>
</div>

<!-- Eco Impact Section -->
<div class="card-premium">
    <div class="card-header">
        <h2 class="card-title">Your Eco Impact</h2>
        <span class="card-badge">Making a Difference</span>
    </div>
    <div class="impact-grid">
        <div class="impact-item">
            <div class="stat-icon">🌍</div>
            <div class="impact-number"><?php echo number_format($totalCO2Saved); ?> kg</div>
            <div class="stat-label">CO2 Emissions Saved</div>
            <div class="stat-label" style="font-size: 0.7rem;">Equivalent to planting <?php echo floor($totalCO2Saved / 22); ?> trees</div>
        </div>
        <div class="impact-item">
            <div class="stat-icon">💧</div>
            <div class="impact-number"><?php echo number_format($totalWaterSaved); ?> L</div>
            <div class="stat-label">Water Saved</div>
            <div class="stat-label" style="font-size: 0.7rem;">Enough for <?php echo floor($totalWaterSaved / 150); ?> showers</div>
        </div>
        <div class="impact-item">
            <div class="stat-icon">🌳</div>
            <div class="impact-number"><?php echo number_format($treesEquivalent); ?></div>
            <div class="stat-label">Trees Equivalent</div>
            <div class="stat-label" style="font-size: 0.7rem;">Oxygen for <?php echo $treesEquivalent * 4; ?> people daily</div>
        </div>
        <div class="impact-item">
            <div class="stat-icon">⚡</div>
            <div class="impact-number"><?php echo number_format($energySaved); ?> kWh</div>
            <div class="stat-label">Energy Saved</div>
            <div class="stat-label" style="font-size: 0.7rem;">Power for <?php echo floor($energySaved / 30); ?> homes monthly</div>
        </div>
    </div>
</div>

<!-- Completed Challenges -->
<?php if(count($completed) > 0): ?>
    <div class="card-premium">
        <div class="card-header">
            <h2 class="card-title">Completed Challenges</h2>
            <span class="card-badge"><?php echo count($completed); ?> Achievements</span>
        </div>
        <div>
            <?php foreach($completed as $challenge): ?>
                <div class="challenge-item">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                        <div>
                            <h3 class="challenge-title"><?php echo htmlspecialchars($challenge['title']); ?></h3>
                            <small style="color: #888;">Completed: <?php echo date('M d, Y', strtotime($challenge['completed_at'])); ?></small>
                        </div>
                        <span class="card-badge" style="background: #e8f5e9;">+<?php echo $challenge['points']; ?> pts</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Recommended Challenges -->
<?php if(count($recommended) > 0): ?>
    <div class="card-premium" style="background: #fff8e1;">
        <div class="card-header">
            <h2 class="card-title">Recommended For You</h2>
            <span class="card-badge">New Challenges</span>
        </div>
        <p style="color: #666; margin-bottom: 1rem;">Based on your progress, here are challenges you might enjoy:</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem;">
            <?php foreach($recommended as $challenge): ?>
                <div style="padding: 1rem; background: white; border-radius: 15px;">
                    <h3 style="margin: 0 0 0.5rem 0; font-size: 1rem; color: #2e7d32;"><?php echo htmlspecialchars($challenge['title']); ?></h3>
                    <p style="font-size: 0.85rem; color: #666;"><?php echo htmlspecialchars(substr($challenge['description'], 0, 80)); ?>...</p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.5rem;">
                        <span class="card-badge">+<?php echo $challenge['points']; ?> pts</span>
                        <a href="challenge.php?join=<?php echo $challenge['id']; ?>" class="btn-premium btn-secondary-premium" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Join Now</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Recent Achievements -->
<?php if(count($recentAchievements) > 0): ?>
    <div class="card-premium">
        <div class="card-header">
            <h2 class="card-title">Recent Achievements</h2>
            <span class="card-badge">Last 30 Days</span>
        </div>
        <div style="margin-top: 1rem;">
            <?php foreach($recentAchievements as $achievement): ?>
                <div class="challenge-item" style="display: flex; align-items: center; gap: 1rem;">
                    <div style="font-size: 1.2rem;">✅</div>
                    <div style="flex: 1;">
                        <strong><?php echo htmlspecialchars($achievement['title']); ?></strong>
                        <div style="font-size: 0.8rem; color: #666;">Challenge completed</div>
                    </div>
                    <div style="font-size: 0.75rem; color: #888;">
                        <?php echo date('M d, Y', strtotime($achievement['completed_at'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Motivation & Next Steps -->
<div class="stats-premium-grid">
    <div class="stat-premium-card streak-card">
        <div class="stat-icon">🔥</div>
        <div class="stat-number"><?php echo $currentStreak; ?></div>
        <div class="stat-label">Total Active Days</div>
        <div class="stat-label" style="margin-top: 0.5rem;">Keep the momentum going!</div>
    </div>
    
    <div class="stat-premium-card">
        <div class="stat-icon">🎯</div>
        <div class="stat-number"><?php echo $pointsToNextLevel; ?></div>
        <div class="stat-label">Points to Next Level</div>
        <div class="stat-label" style="margin-top: 0.5rem;">Complete <?php echo ceil($pointsToNextLevel / 20); ?> more challenges</div>
        <div class="progress-premium" style="margin-top: 0.5rem;">
            <div class="progress-fill-premium" style="width: <?php echo $progressToNext; ?>%"></div>
        </div>
    </div>
</div>

<!-- Call to Action -->
<div class="card-premium" style="background: linear-gradient(135deg, #2e7d32, #1b5e20); color: white; text-align: center;">
    <h2 style="color: white; margin-bottom: 0.5rem;">Keep Making a Difference!</h2>
    <p style="margin-bottom: 1rem;">Every small action counts. Continue your eco-journey and inspire others.</p>
    <div style="margin-top: 1rem;">
        <a href="challenge.php" class="btn-premium btn-secondary-premium">Take on New Challenge</a>
        <a href="tips.php" class="btn-premium btn-secondary-premium" style="margin-left: 1rem;">Discover New Tips</a>
    </div>
</div>

<script>
    // Add animation to cards as they scroll into view
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.style.opacity = '0';
                entry.target.style.transform = 'translateY(20px)';
                entry.target.style.transition = 'all 0.5s ease';
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, 100);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.card-premium, .stat-premium-card').forEach(el => {
        observer.observe(el);
    });
</script>

<?php include 'components/footer.php'; ?>