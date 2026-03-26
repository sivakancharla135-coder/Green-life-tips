<?php
// ============================================
// challenge.php - Challenges Page with 10 New Challenges
// ============================================
session_start();
include 'config/db.php';
include 'components/header.php';

$message = '';
$error = '';

// Function to check and insert default challenges if they don't exist
function insertDefaultChallenges($pdo) {
    $defaultChallenges = [
        [
            'title' => 'Plastic-Free Week',
            'description' => 'Go an entire week without using any single-use plastic items. Say no to plastic bags, bottles, and packaging.',
            'points' => 30,
            'end_date' => date('Y-m-d', strtotime('+30 days'))
        ],
        [
            'title' => 'Plant a Tree',
            'description' => 'Plant a tree in your neighborhood, garden, or participate in a community tree-planting event.',
            'points' => 25,
            'end_date' => date('Y-m-d', strtotime('+45 days'))
        ],
        [
            'title' => 'Water Conservation Week',
            'description' => 'Reduce water usage by taking shorter showers, fixing leaks, and turning off tap while brushing.',
            'points' => 20,
            'end_date' => date('Y-m-d', strtotime('+14 days'))
        ],
        [
            'title' => 'LED Bulb Conversion',
            'description' => 'Replace at least 5 traditional incandescent bulbs with energy-efficient LED bulbs in your home.',
            'points' => 20,
            'end_date' => date('Y-m-d', strtotime('+21 days'))
        ],
        [
            'title' => 'Start Composting',
            'description' => 'Start a compost bin for kitchen scraps and yard waste. Turn your food waste into nutrient-rich soil.',
            'points' => 25,
            'end_date' => date('Y-m-d', strtotime('+60 days'))
        ],
        [
            'title' => 'Walk or Bike Challenge',
            'description' => 'Choose walking or biking for all trips under 2 miles for one full week.',
            'points' => 25,
            'end_date' => date('Y-m-d', strtotime('+14 days'))
        ],
        [
            'title' => 'Meat-Free Challenge',
            'description' => 'Go meat-free for an entire week. Explore delicious plant-based alternatives.',
            'points' => 35,
            'end_date' => date('Y-m-d', strtotime('+30 days'))
        ],
        [
            'title' => 'Community Cleanup',
            'description' => 'Participate in or organize a local community cleanup event in your neighborhood or park.',
            'points' => 40,
            'end_date' => date('Y-m-d', strtotime('+45 days'))
        ],
        [
            'title' => 'Energy Audit Challenge',
            'description' => 'Conduct an energy audit of your home and implement at least 3 energy-saving measures.',
            'points' => 50,
            'end_date' => date('Y-m-d', strtotime('+60 days'))
        ],
        [
            'title' => 'Teach Someone About Eco',
            'description' => 'Teach a friend, family member, or colleague about an eco-friendly practice or habit.',
            'points' => 15,
            'end_date' => date('Y-m-d', strtotime('+21 days'))
        ],
        [
            'title' => 'Second Hand Shopping',
            'description' => 'Buy at least 5 items from thrift stores, garage sales, or online second-hand marketplaces.',
            'points' => 20,
            'end_date' => date('Y-m-d', strtotime('+45 days'))
        ],
        [
            'title' => 'Use Public Transit',
            'description' => 'Use public transportation (bus, train, metro) instead of driving for a full week.',
            'points' => 20,
            'end_date' => date('Y-m-d', strtotime('+10 days'))
        ],
        [
            'title' => 'Carpool Challenge',
            'description' => 'Organize or join a carpool with coworkers or neighbors for at least 5 trips.',
            'points' => 30,
            'end_date' => date('Y-m-d', strtotime('+30 days'))
        ],
        [
            'title' => 'Rainwater Harvesting',
            'description' => 'Set up a rain barrel or simple rainwater collection system for your garden.',
            'points' => 35,
            'end_date' => date('Y-m-d', strtotime('+45 days'))
        ],
        [
            'title' => 'Digital Carbon Cleanup',
            'description' => 'Unsubscribe from unwanted emails, delete old files, and reduce your digital carbon footprint.',
            'points' => 15,
            'end_date' => date('Y-m-d', strtotime('+7 days'))
        ],
        [
            'title' => 'Grow Your Own Food',
            'description' => 'Start a small vegetable garden or grow herbs on your balcony or windowsill.',
            'points' => 30,
            'end_date' => date('Y-m-d', strtotime('+90 days'))
        ],
        [
            'title' => 'Zero Waste Shopping',
            'description' => 'Do your grocery shopping using only reusable bags, containers, and buying package-free items.',
            'points' => 25,
            'end_date' => date('Y-m-d', strtotime('+14 days'))
        ],
        [
            'title' => 'Fix Leaky Faucets',
            'description' => 'Repair any leaking faucets or pipes in your home. Every drop counts!',
            'points' => 20,
            'end_date' => date('Y-m-d', strtotime('+30 days'))
        ],
        [
            'title' => 'Solar Light Installation',
            'description' => 'Install solar-powered outdoor lights in your garden, patio, or balcony.',
            'points' => 35,
            'end_date' => date('Y-m-d', strtotime('+30 days'))
        ]
    ];
    
    foreach($defaultChallenges as $challenge) {
        // Check if challenge already exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM challenges WHERE title = ?");
        $stmt->execute([$challenge['title']]);
        $exists = $stmt->fetchColumn();
        
        if(!$exists) {
            $stmt = $pdo->prepare("INSERT INTO challenges (title, description, points, end_date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$challenge['title'], $challenge['description'], $challenge['points'], $challenge['end_date']]);
        }
    }
}

// Insert default challenges
insertDefaultChallenges($pdo);

// Handle joining challenge
if(isset($_POST['join_challenge']) && isset($_SESSION['user_id'])) {
    $challenge_id = $_POST['challenge_id'];
    $user_id = $_SESSION['user_id'];
    
    // Check if already joined
    $stmt = $pdo->prepare("SELECT * FROM user_challenges WHERE user_id = ? AND challenge_id = ?");
    $stmt->execute([$user_id, $challenge_id]);
    if(!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO user_challenges (user_id, challenge_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $challenge_id]);
        $message = 'Successfully joined the challenge! Start making a difference today!';
    } else {
        $error = 'You have already joined this challenge!';
    }
}

// Handle completing challenge
if(isset($_POST['complete_challenge']) && isset($_SESSION['user_id'])) {
    $challenge_id = $_POST['challenge_id'];
    $user_id = $_SESSION['user_id'];
    
    // Check if challenge is already completed
    $stmt = $pdo->prepare("SELECT status FROM user_challenges WHERE user_id = ? AND challenge_id = ?");
    $stmt->execute([$user_id, $challenge_id]);
    $status = $stmt->fetchColumn();
    
    if($status == 'completed') {
        $error = 'You have already completed this challenge!';
    } elseif($status == 'joined') {
        $stmt = $pdo->prepare("UPDATE user_challenges SET status = 'completed', completed_at = NOW() WHERE user_id = ? AND challenge_id = ? AND status = 'joined'");
        $stmt->execute([$user_id, $challenge_id]);
        
        // Add points to user
        $stmt = $pdo->prepare("SELECT points FROM challenges WHERE id = ?");
        $stmt->execute([$challenge_id]);
        $points = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("UPDATE users SET points = points + ? WHERE id = ?");
        $stmt->execute([$points, $user_id]);
        
        $message = '🎉 Challenge completed! You earned ' . $points . ' points! Great job making a difference!';
    } else {
        $error = 'You need to join this challenge first!';
    }
}

// Get all challenges
$sql = "SELECT * FROM challenges WHERE (end_date >= CURDATE() OR end_date IS NULL) ORDER BY 
    CASE 
        WHEN end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) THEN 1
        WHEN end_date IS NULL THEN 2
        ELSE 3
    END,
    points DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$challenges = $stmt->fetchAll();

// Get user's joined challenges if logged in
$joined = [];
if(isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT challenge_id, status FROM user_challenges WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $joined = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}

// Get challenge statistics
$totalChallenges = count($challenges);
$completedCount = 0;
$activeCount = 0;
if(isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_challenges WHERE user_id = ? AND status = 'completed'");
    $stmt->execute([$_SESSION['user_id']]);
    $completedCount = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_challenges WHERE user_id = ? AND status = 'joined'");
    $stmt->execute([$_SESSION['user_id']]);
    $activeCount = $stmt->fetchColumn();
}
?>

<style>
    .stats-summary {
        display: flex;
        gap: 2rem;
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        padding: 1rem 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        justify-content: space-around;
        flex-wrap: wrap;
    }
    
    .stat-badge {
        text-align: center;
    }
    
    .stat-number {
        font-size: 1.5rem;
        font-weight: bold;
        color: #2e7d32;
    }
    
    .challenge-card {
        transition: transform 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .challenge-card:hover {
        transform: translateY(-5px);
    }
    
    .challenge-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: #ffd54f;
        color: #1b5e20;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: bold;
    }
    
    .points-badge {
        display: inline-block;
        background: #ffd54f;
        padding: 0.2rem 0.6rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: bold;
        color: #1b5e20;
    }
    
    .deadline-soon {
        color: #ff9800;
        font-weight: bold;
    }
    
    .deadline-expired {
        color: #f44336;
    }
    
    .alert {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1rem;
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .btn {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    
    .btn-primary {
        background: #2e7d32;
        color: white;
    }
    
    .btn-primary:hover {
        background: #1b5e20;
        transform: translateY(-2px);
    }
    
    .btn-primary:disabled {
        background: #ccc;
        cursor: not-allowed;
        transform: none;
    }
    
    .card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    
    .challenge-count {
        background: #2e7d32;
        color: white;
        padding: 0.2rem 0.6rem;
        border-radius: 20px;
        font-size: 0.8rem;
        margin-left: 0.5rem;
    }
</style>

<h1 style="color: #2e7d32;">
    🏆 Eco Challenges 
    <span class="challenge-count"><?php echo $totalChallenges; ?> Active</span>
</h1>
<p style="margin-bottom: 1rem;">Join challenges, earn points, and make a real difference for our planet!</p>

<?php if($message): ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>
<?php if($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<!-- User Stats Summary -->
<?php if(isset($_SESSION['user_id'])): ?>
<div class="stats-summary">
    <div class="stat-badge">
        <div class="stat-number"><?php echo $completedCount; ?></div>
        <div>Challenges Completed</div>
    </div>
    <div class="stat-badge">
        <div class="stat-number"><?php echo $activeCount; ?></div>
        <div>Active Challenges</div>
    </div>
    <div class="stat-badge">
        <div class="stat-number"><?php echo $totalChallenges - ($completedCount + $activeCount); ?></div>
        <div>Available Challenges</div>
    </div>
</div>
<?php endif; ?>

<!-- Challenges Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 1.5rem; margin-top: 1rem;">
    <?php if(count($challenges) > 0): ?>
        <?php foreach($challenges as $challenge): 
            $daysLeft = $challenge['end_date'] ? ceil((strtotime($challenge['end_date']) - time()) / (60 * 60 * 24)) : null;
            $isUrgent = $daysLeft !== null && $daysLeft <= 7 && $daysLeft > 0;
            $isExpired = $daysLeft !== null && $daysLeft < 0;
        ?>
            <div class="card challenge-card">
                <?php if(isset($joined[$challenge['id']])): ?>
                    <div class="challenge-badge">
                        <?php echo $joined[$challenge['id']] == 'completed' ? '✓ Completed' : '🔥 Active'; ?>
                    </div>
                <?php endif; ?>
                
                <h3><?php echo htmlspecialchars($challenge['title']); ?></h3>
                
                <div style="margin: 0.5rem 0;">
                    <span class="points-badge">
                        ⭐ <?php echo $challenge['points']; ?> points
                    </span>
                </div>
                
                <p><?php echo htmlspecialchars($challenge['description']); ?></p>
                
                <div style="margin: 1rem 0;">
                    <?php if($challenge['end_date']): ?>
                        <p>
                            <strong>📅 Deadline:</strong> 
                            <span class="<?php echo $isUrgent ? 'deadline-soon' : ($isExpired ? 'deadline-expired' : ''); ?>">
                                <?php echo date('M d, Y', strtotime($challenge['end_date'])); ?>
                                <?php if($daysLeft > 0): ?>
                                    (<?php echo $daysLeft; ?> days left)
                                <?php elseif($daysLeft == 0): ?>
                                    (Today)
                                <?php elseif($isExpired): ?>
                                    (Expired)
                                <?php endif; ?>
                            </span>
                        </p>
                    <?php else: ?>
                        <p><strong>📅 Deadline:</strong> No deadline (always active)</p>
                    <?php endif; ?>
                </div>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if(isset($joined[$challenge['id']])): ?>
                        <?php if($joined[$challenge['id']] == 'completed'): ?>
                            <button class="btn btn-primary" disabled style="width: 100%; background: #ccc;">✓ Completed</button>
                        <?php else: ?>
                            <?php if(!$isExpired): ?>
                                <form method="POST" style="display: inline; width: 100%;">
                                    <input type="hidden" name="challenge_id" value="<?php echo $challenge['id']; ?>">
                                    <button type="submit" name="complete_challenge" class="btn btn-primary" style="width: 100%;">Mark as Complete</button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-primary" disabled style="width: 100%; background: #ccc;">Challenge Expired</button>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <?php if(!$isExpired): ?>
                            <form method="POST" style="display: inline; width: 100%;">
                                <input type="hidden" name="challenge_id" value="<?php echo $challenge['id']; ?>">
                                <button type="submit" name="join_challenge" class="btn btn-primary" style="width: 100%;">Join Challenge</button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-primary" disabled style="width: 100%; background: #ccc;">Challenge Expired</button>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="auth/login.php" class="btn btn-primary" style="display: block; text-align: center;">Login to Join</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="card" style="grid-column: 1/-1; text-align: center;">
            <h3>No challenges found</h3>
            <p>Check back soon for new eco challenges!</p>
        </div>
    <?php endif; ?>
</div>

<!-- Admin Section to Add More Challenges -->
<?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
<div class="card" style="margin-top: 2rem; background: #f5f5f5;">
    <h3>📝 Admin: Add New Challenge</h3>
    <form method="POST" action="api/add_challenge.php">
        <input type="text" name="title" placeholder="Challenge Title" required style="width: 100%; margin-bottom: 0.5rem; padding: 8px; border: 1px solid #ddd; border-radius: 8px;">
        <textarea name="description" rows="3" placeholder="Description" required style="width: 100%; margin-bottom: 0.5rem; padding: 8px; border: 1px solid #ddd; border-radius: 8px;"></textarea>
        <input type="number" name="points" placeholder="Points" required style="width: 100%; margin-bottom: 0.5rem; padding: 8px; border: 1px solid #ddd; border-radius: 8px;">
        <input type="date" name="end_date" style="width: 100%; margin-bottom: 0.5rem; padding: 8px; border: 1px solid #ddd; border-radius: 8px;">
        <small style="display: block; margin-bottom: 0.5rem;">Leave date empty for no deadline</small>
        <button type="submit" class="btn btn-primary">Add Challenge</button>
    </form>
</div>
<?php endif; ?>

<?php include 'components/footer.php'; ?>