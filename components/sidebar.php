<?php
// ============================================
// components/sidebar.php - Sidebar Component (No Emojis)
// ============================================
?>

<style>
    .sidebar {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        position: sticky;
        top: 100px;
    }
    
    .sidebar-section {
        margin-bottom: 2rem;
        border-bottom: 1px solid #e0e0e0;
        padding-bottom: 1.5rem;
    }
    
    .sidebar-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .sidebar-title {
        color: #2e7d32;
        font-size: 1.2rem;
        margin-bottom: 1rem;
        font-weight: bold;
        border-left: 4px solid #ffd54f;
        padding-left: 0.8rem;
    }
    
    .sidebar-list {
        list-style: none;
        padding: 0;
    }
    
    .sidebar-list li {
        margin-bottom: 0.8rem;
    }
    
    .sidebar-list a {
        color: #555;
        text-decoration: none;
        transition: all 0.3s ease;
        display: block;
        padding: 0.5rem;
        border-radius: 8px;
    }
    
    .sidebar-list a:hover {
        color: #2e7d32;
        background: #e8f5e9;
        transform: translateX(5px);
    }
    
    .sidebar-stats {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-radius: 12px;
        padding: 1rem;
        margin-top: 1rem;
    }
    
    .stat-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.8rem;
        font-size: 0.9rem;
    }
    
    .stat-label {
        color: #2e7d32;
        font-weight: 500;
    }
    
    .stat-value {
        font-weight: bold;
        color: #1b5e20;
    }
    
    .progress-bar {
        background: #e0e0e0;
        border-radius: 10px;
        height: 8px;
        overflow: hidden;
        margin: 0.5rem 0;
    }
    
    .progress-fill {
        background: #2e7d32;
        height: 100%;
        border-radius: 10px;
        transition: width 0.3s ease;
    }
    
    .tip-card {
        background: #fff8e1;
        border-left: 4px solid #ffd54f;
        padding: 1rem;
        border-radius: 8px;
        margin-top: 1rem;
    }
    
    .tip-card p {
        margin: 0;
        font-size: 0.9rem;
        color: #666;
    }
    
    .tip-card strong {
        color: #2e7d32;
        display: block;
        margin-bottom: 0.5rem;
    }
    
    .badge {
        display: inline-block;
        background: #ffd54f;
        color: #1b5e20;
        padding: 0.2rem 0.6rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: bold;
    }
    
    .user-info {
        text-align: center;
        margin-bottom: 1rem;
    }
    
    .user-avatar {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #2e7d32, #1b5e20);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2rem;
        font-weight: bold;
        color: white;
    }
    
    .user-name {
        font-size: 1.1rem;
        font-weight: bold;
        color: #2e7d32;
    }
    
    .user-points {
        font-size: 0.9rem;
        color: #666;
        margin-top: 0.3rem;
    }
    
    .quick-actions {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .quick-btn {
        background: #f5f5f5;
        padding: 0.6rem;
        text-align: center;
        border-radius: 8px;
        text-decoration: none;
        color: #2e7d32;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: block;
    }
    
    .quick-btn:hover {
        background: #2e7d32;
        color: white;
        transform: translateY(-2px);
    }
    
    .newsletter-input {
        width: 100%;
        padding: 8px;
        margin-bottom: 8px;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-sizing: border-box;
    }
    
    .social-links {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .social-link {
        text-decoration: none;
        color: #2e7d32;
        transition: transform 0.3s ease;
        padding: 0.3rem 0.6rem;
        border-radius: 5px;
    }
    
    .social-link:hover {
        transform: translateY(-3px);
        background: #e8f5e9;
        color: #1b5e20;
    }
    
    @media (max-width: 768px) {
        .sidebar {
            position: static;
            margin-top: 2rem;
        }
    }
</style>

<aside class="sidebar">
    <?php if(isset($_SESSION['user_id'])): 
        $user_id = $_SESSION['user_id'];
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_challenges WHERE user_id = ? AND status = 'completed'");
        $stmt->execute([$user_id]);
        $completedCount = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_challenges WHERE user_id = ? AND status = 'joined'");
        $stmt->execute([$user_id]);
        $activeCount = $stmt->fetchColumn();
    ?>
        <!-- User Profile Section -->
        <div class="sidebar-section">
            <div class="user-info">
                <div class="user-avatar">
                    EP
                </div>
                <div class="user-name"><?php echo htmlspecialchars($user['username']); ?></div>
                <div class="user-points"><?php echo $user['points']; ?> Eco Points</div>
            </div>
            
            <div class="sidebar-stats">
                <div class="stat-item">
                    <span class="stat-label">Completed Challenges</span>
                    <span class="stat-value"><?php echo $completedCount; ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Active Challenges</span>
                    <span class="stat-value"><?php echo $activeCount; ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">CO2 Saved</span>
                    <span class="stat-value"><?php echo $user['points'] * 5; ?> kg</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo min(100, ($user['points'] / 100) * 100); ?>%"></div>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Next Level Progress</span>
                    <span class="stat-value"><?php echo $user['points'] % 100; ?>/100</span>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="sidebar-section">
            <div class="sidebar-title">Quick Actions</div>
            <div class="quick-actions">
                <a href="../daily-tip.php" class="quick-btn">Daily Tip</a>
                <a href="../challenge.php" class="quick-btn">Join a Challenge</a>
                <a href="../dashboard.php" class="quick-btn">View Dashboard</a>
            </div>
        </div>
        
    <?php else: ?>
        <!-- Guest Section -->
        <div class="sidebar-section">
            <div class="sidebar-title">Join the Movement</div>
            <p style="color: #666; margin-bottom: 1rem;">Start your eco-journey today and make a difference!</p>
            <a href="../auth/register.php" class="quick-btn" style="display: block; text-align: center; background: #2e7d32; color: white;">Sign Up Now</a>
            <a href="../auth/login.php" class="quick-btn" style="display: block; text-align: center; margin-top: 0.5rem;">Login</a>
        </div>
    <?php endif; ?>
    
    <!-- Categories Section -->
    <div class="sidebar-section">
        <div class="sidebar-title">Explore Topics</div>
        <ul class="sidebar-list">
            <li><a href="../tips.php?category=Waste">Waste Reduction</a></li>
            <li><a href="../tips.php?category=Water">Water Conservation</a></li>
            <li><a href="../tips.php?category=Nature">Nature & Trees</a></li>
            <li><a href="../tips.php?category=Energy">Energy Saving</a></li>
            <li><a href="../tips.php">All Tips</a></li>
        </ul>
    </div>
    
    <!-- Random Eco Tip -->
    <div class="sidebar-section">
        <div class="sidebar-title">Eco Tip of the Day</div>
        <?php
        $stmt = $pdo->query("SELECT * FROM tips ORDER BY RAND() LIMIT 1");
        $randomTip = $stmt->fetch();
        if($randomTip): ?>
            <div class="tip-card">
                <strong><?php echo htmlspecialchars($randomTip['title']); ?></strong>
                <p><?php echo htmlspecialchars(substr($randomTip['content'], 0, 80)) . '...'; ?></p>
                <a href="../daily-tip.php" style="font-size: 0.8rem; color: #2e7d32; text-decoration: none;">Read more →</a>
            </div>
        <?php else: ?>
            <div class="tip-card">
                <strong>Stay Green!</strong>
                <p>Every small action counts towards a better planet.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Leaderboard Section -->
    <div class="sidebar-section">
        <div class="sidebar-title">Top Eco Warriors</div>
        <?php
        $stmt = $pdo->query("SELECT username, points FROM users ORDER BY points DESC LIMIT 5");
        $leaders = $stmt->fetchAll();
        ?>
        <ul class="sidebar-list">
            <?php 
            $i = 1;
            foreach($leaders as $leader): 
            ?>
                <li style="display: flex; justify-content: space-between; align-items: center;">
                    <span><?php echo $i; ?>. <?php echo htmlspecialchars($leader['username']); ?></span>
                    <span class="badge"><?php echo $leader['points']; ?> pts</span>
                </li>
            <?php 
            $i++;
            endforeach; 
            if(empty($leaders)): ?>
                <li>No users yet. Be the first!</li>
            <?php endif; ?>
        </ul>
        <?php if(isset($_SESSION['user_id']) && !empty($leaders)): 
            $stmt = $pdo->prepare("SELECT COUNT(*) + 1 as rank FROM users WHERE points > (SELECT points FROM users WHERE id = ?)");
            $stmt->execute([$_SESSION['user_id']]);
            $rank = $stmt->fetchColumn();
        ?>
            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #e0e0e0;">
                <div class="stat-item">
                    <span class="stat-label">Your Rank</span>
                    <span class="stat-value">#<?php echo $rank; ?></span>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Environmental Stats -->
    <div class="sidebar-section">
        <div class="sidebar-title">Global Impact</div>
        <?php
        $totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $totalPoints = $pdo->query("SELECT SUM(points) FROM users")->fetchColumn();
        $totalCompleted = $pdo->query("SELECT COUNT(*) FROM user_challenges WHERE status='completed'")->fetchColumn();
        ?>
        <div class="sidebar-stats">
            <div class="stat-item">
                <span class="stat-label">Active Members</span>
                <span class="stat-value"><?php echo $totalUsers; ?></span>
            </div>
            <div class="stat-item">
                <span class="stat-label">Challenges Completed</span>
                <span class="stat-value"><?php echo $totalCompleted; ?></span>
            </div>
            <div class="stat-item">
                <span class="stat-label">CO2 Saved</span>
                <span class="stat-value"><?php echo $totalPoints * 5; ?> kg</span>
            </div>
            <div class="stat-item">
                <span class="stat-label">Water Saved</span>
                <span class="stat-value"><?php echo $totalPoints * 10; ?> L</span>
            </div>
        </div>
    </div>
    
    <!-- Newsletter Section -->
    <div class="sidebar-section">
        <div class="sidebar-title">Stay Updated</div>
        <form method="POST" action="../subscribe.php" style="margin-top: 0.5rem;">
            <input type="email" name="email" placeholder="Your email address" class="newsletter-input" required>
            <button type="submit" class="quick-btn" style="width: 100%; background: #2e7d32; color: white; border: none;">Subscribe</button>
        </form>
        <p style="font-size: 0.7rem; color: #888; margin-top: 0.5rem;">Get weekly eco tips and challenges!</p>
    </div>
    
    <!-- Social Links -->
    <div class="sidebar-section">
        <div class="sidebar-title">Connect With Us</div>
        <div class="social-links">
            <a href="#" class="social-link">Facebook</a>
            <a href="#" class="social-link">Twitter</a>
            <a href="#" class="social-link">Instagram</a>
            <a href="#" class="social-link">LinkedIn</a>
        </div>
    </div>
</aside>