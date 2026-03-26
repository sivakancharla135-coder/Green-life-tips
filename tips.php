<?php
// ============================================
// tips.php - Tips Page with 15+ Tips
// ============================================
session_start();
include 'config/db.php';
include 'components/header.php';

// Function to check and insert default tips if they don't exist
function insertDefaultTips($pdo) {
    $defaultTips = [
        [
            'title' => 'Use Reusable Shopping Bags',
            'content' => 'Keep reusable bags in your car or by the door so you never forget them. One reusable bag can replace over 500 plastic bags in its lifetime.',
            'category' => 'Waste'
        ],
        [
            'title' => 'Fix Dripping Faucets',
            'content' => 'A dripping faucet can waste up to 3,000 gallons of water per year. Fix leaks promptly to save water and money.',
            'category' => 'Water'
        ],
        [
            'title' => 'Start a Home Garden',
            'content' => 'Growing your own vegetables reduces food miles and packaging waste. Even a small herb garden on your windowsill makes a difference.',
            'category' => 'Nature'
        ],
        [
            'title' => 'Unplug Electronics When Not in Use',
            'content' => 'Electronics consume energy even when turned off. Unplug chargers, TVs, and computers to save up to 10% on your electricity bill.',
            'category' => 'Energy'
        ],
        [
            'title' => 'Use a Reusable Water Bottle',
            'content' => 'Single-use plastic bottles take 450 years to decompose. Invest in a quality reusable bottle and fill it with tap water.',
            'category' => 'Waste'
        ],
        [
            'title' => 'Take Shorter Showers',
            'content' => 'Reducing your shower time by just 2 minutes can save up to 1,500 gallons of water per year.',
            'category' => 'Water'
        ],
        [
            'title' => 'Plant Native Species',
            'content' => 'Native plants require less water and maintenance while providing habitat for local wildlife and pollinators.',
            'category' => 'Nature'
        ],
        [
            'title' => 'Use Energy-Efficient Appliances',
            'content' => 'Look for ENERGY STAR certified products. They use 10-50% less energy than standard models.',
            'category' => 'Energy'
        ],
        [
            'title' => 'Compost Food Scraps',
            'content' => 'Food waste in landfills produces methane gas. Composting turns kitchen scraps into nutrient-rich soil for your garden.',
            'category' => 'Waste'
        ],
        [
            'title' => 'Collect Rainwater',
            'content' => 'Install a rain barrel to collect water for your garden. It reduces water bills and conserves treated drinking water.',
            'category' => 'Water'
        ],
        [
            'title' => 'Create a Wildlife-Friendly Yard',
            'content' => 'Add bird feeders, butterfly gardens, and bee hotels to support local ecosystems and biodiversity.',
            'category' => 'Nature'
        ],
        [
            'title' => 'Use Natural Light',
            'content' => 'Open curtains and blinds during the day instead of turning on lights. It saves energy and improves mood.',
            'category' => 'Energy'
        ],
        [
            'title' => 'Say No to Straws',
            'content' => 'Plastic straws are one of the top 10 items found in ocean cleanup. Use reusable metal or bamboo straws, or simply skip them.',
            'category' => 'Waste'
        ],
        [
            'title' => 'Wash Clothes in Cold Water',
            'content' => '90% of the energy used by washing machines goes to heating water. Switch to cold water to save energy and make clothes last longer.',
            'category' => 'Energy'
        ],
        [
            'title' => 'Carpool or Use Public Transit',
            'content' => 'Sharing rides reduces carbon emissions, traffic congestion, and saves money on fuel and parking.',
            'category' => 'Transport'
        ],
        [
            'title' => 'Buy Local and Seasonal Food',
            'content' => 'Local produce requires less transportation and supports local farmers. Seasonal food is often fresher and more nutritious.',
            'category' => 'Lifestyle'
        ],
        [
            'title' => 'Use Cloth Instead of Paper Towels',
            'content' => 'Switch to washable cloth towels and napkins. One family can save hundreds of paper towels per year.',
            'category' => 'Waste'
        ],
        [
            'title' => 'Install a Low-Flow Showerhead',
            'content' => 'Low-flow showerheads reduce water usage by up to 40% without sacrificing water pressure.',
            'category' => 'Water'
        ],
        [
            'title' => 'Join a Community Cleanup',
            'content' => 'Participate in local cleanup events to remove litter from parks, beaches, and neighborhoods.',
            'category' => 'Nature'
        ],
        [
            'title' => 'Use a Programmable Thermostat',
            'content' => 'Set your thermostat to adjust temperatures when you\'re away or sleeping. It can save up to 10% on heating and cooling costs.',
            'category' => 'Energy'
        ],
        [
            'title' => 'Repair Instead of Replace',
            'content' => 'Before throwing away broken items, try to repair them. It reduces waste and saves money.',
            'category' => 'Waste'
        ],
        [
            'title' => 'Use a Bicycle for Short Trips',
            'content' => 'Biking produces zero emissions and provides great exercise. Perfect for trips under 3 miles.',
            'category' => 'Transport'
        ],
        [
            'title' => 'Reduce Food Waste',
            'content' => 'Plan meals, store food properly, and use leftovers creatively. Food waste is a major contributor to greenhouse gas emissions.',
            'category' => 'Lifestyle'
        ],
        [
            'title' => 'Install Solar Panels',
            'content' => 'Solar energy reduces reliance on fossil fuels. Many areas offer tax incentives and rebates for solar installation.',
            'category' => 'Energy'
        ],
        [
            'title' => 'Use Rechargeable Batteries',
            'content' => 'Rechargeable batteries can be reused hundreds of times, reducing toxic waste in landfills.',
            'category' => 'Waste'
        ]
    ];
    
    foreach($defaultTips as $tip) {
        // Check if tip already exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tips WHERE title = ?");
        $stmt->execute([$tip['title']]);
        $exists = $stmt->fetchColumn();
        
        if(!$exists) {
            $stmt = $pdo->prepare("INSERT INTO tips (title, content, category) VALUES (?, ?, ?)");
            $stmt->execute([$tip['title'], $tip['content'], $tip['category']]);
        }
    }
}

// Insert default tips
insertDefaultTips($pdo);

$category = isset($_GET['category']) ? $_GET['category'] : '';
$sql = "SELECT * FROM tips";
if($category) {
    $sql .= " WHERE category = :category";
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
if($category) {
    $stmt->execute(['category' => $category]);
} else {
    $stmt->execute();
}
$tips = $stmt->fetchAll();

// Get category counts for display
$categoryCounts = [];
$stmt = $pdo->query("SELECT category, COUNT(*) as count FROM tips GROUP BY category");
$counts = $stmt->fetchAll();
foreach($counts as $count) {
    $categoryCounts[$count['category']] = $count['count'];
}

// Get total tips count
$totalTips = count($tips);
?>

<style>
    .stats-bar {
        display: flex;
        gap: 1rem;
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        padding: 1rem 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        justify-content: space-around;
        flex-wrap: wrap;
    }
    
    .stat-item {
        text-align: center;
    }
    
    .stat-number {
        font-size: 1.5rem;
        font-weight: bold;
        color: #2e7d32;
    }
    
    .filter-buttons {
        margin-bottom: 2rem;
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .btn {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
    }
    
    .btn-primary {
        background: #2e7d32;
        color: white;
    }
    
    .btn-secondary {
        background: #e0e0e0;
        color: #2e7d32;
    }
    
    .btn-secondary:hover {
        background: #c8e6c9;
        transform: translateY(-2px);
    }
    
    .btn-primary:hover {
        background: #1b5e20;
        transform: translateY(-2px);
    }
    
    .tip-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        position: relative;
    }
    
    .tip-card:hover {
        transform: translateY(-5px);
    }
    
    .category-badge {
        display: inline-block;
        background: #e8f5e9;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: bold;
        color: #2e7d32;
        margin-bottom: 0.8rem;
    }
    
    .tip-title {
        margin: 0 0 0.8rem 0;
        color: #2e7d32;
        font-size: 1.2rem;
    }
    
    .tip-content {
        color: #555;
        line-height: 1.5;
        margin-bottom: 1rem;
    }
    
    .tip-date {
        color: #888;
        font-size: 0.7rem;
    }
    
    .card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        margin-top: 2rem;
    }
    
    input, textarea, select {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
        box-sizing: border-box;
    }
    
    .tips-count {
        background: #2e7d32;
        color: white;
        padding: 0.2rem 0.6rem;
        border-radius: 20px;
        font-size: 0.8rem;
        margin-left: 0.5rem;
    }
</style>

<h1 style="color: #2e7d32;">
    🌿 Eco-Friendly Tips 
    <span class="tips-count"><?php echo $totalTips; ?> Tips</span>
</h1>
<p style="margin-bottom: 1rem;">Discover simple ways to live a more sustainable life.</p>

<!-- Statistics Bar -->
<div class="stats-bar">
    <div class="stat-item">
        <div class="stat-number"><?php echo $totalTips; ?></div>
        <div>Total Tips</div>
    </div>
    <?php foreach(['Waste', 'Water', 'Nature', 'Energy', 'Transport', 'Lifestyle'] as $cat): 
        if(isset($categoryCounts[$cat])): ?>
        <div class="stat-item">
            <div class="stat-number"><?php echo $categoryCounts[$cat]; ?></div>
            <div><?php echo $cat; ?></div>
        </div>
    <?php endif; endforeach; ?>
</div>

<!-- Filter Buttons -->
<div class="filter-buttons">
    <a href="tips.php" class="btn <?php echo !$category ? 'btn-primary' : 'btn-secondary'; ?>">📚 All Tips</a>
    <a href="tips.php?category=Waste" class="btn <?php echo $category == 'Waste' ? 'btn-primary' : 'btn-secondary'; ?>">♻️ Waste (<?php echo isset($categoryCounts['Waste']) ? $categoryCounts['Waste'] : 0; ?>)</a>
    <a href="tips.php?category=Water" class="btn <?php echo $category == 'Water' ? 'btn-primary' : 'btn-secondary'; ?>">💧 Water (<?php echo isset($categoryCounts['Water']) ? $categoryCounts['Water'] : 0; ?>)</a>
    <a href="tips.php?category=Nature" class="btn <?php echo $category == 'Nature' ? 'btn-primary' : 'btn-secondary'; ?>">🌳 Nature (<?php echo isset($categoryCounts['Nature']) ? $categoryCounts['Nature'] : 0; ?>)</a>
    <a href="tips.php?category=Energy" class="btn <?php echo $category == 'Energy' ? 'btn-primary' : 'btn-secondary'; ?>">⚡ Energy (<?php echo isset($categoryCounts['Energy']) ? $categoryCounts['Energy'] : 0; ?>)</a>
    <a href="tips.php?category=Transport" class="btn <?php echo $category == 'Transport' ? 'btn-primary' : 'btn-secondary'; ?>">🚗 Transport (<?php echo isset($categoryCounts['Transport']) ? $categoryCounts['Transport'] : 0; ?>)</a>
    <a href="tips.php?category=Lifestyle" class="btn <?php echo $category == 'Lifestyle' ? 'btn-primary' : 'btn-secondary'; ?>">🌟 Lifestyle (<?php echo isset($categoryCounts['Lifestyle']) ? $categoryCounts['Lifestyle'] : 0; ?>)</a>
</div>

<!-- Tips Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 1.5rem;">
    <?php if(count($tips) > 0): ?>
        <?php foreach($tips as $tip): ?>
            <div class="tip-card">
                <div class="category-badge">
                    <?php 
                    $categoryIcon = [
                        'Waste' => '♻️',
                        'Water' => '💧',
                        'Nature' => '🌳',
                        'Energy' => '⚡',
                        'Transport' => '🚗',
                        'Lifestyle' => '🌟'
                    ];
                    $icon = isset($categoryIcon[$tip['category']]) ? $categoryIcon[$tip['category']] : '🌿';
                    echo $icon . ' ' . htmlspecialchars($tip['category']); 
                    ?>
                </div>
                <h3 class="tip-title"><?php echo htmlspecialchars($tip['title']); ?></h3>
                <p class="tip-content"><?php echo htmlspecialchars($tip['content']); ?></p>
                <div class="tip-date">
                    📅 Posted: <?php echo date('M d, Y', strtotime($tip['created_at'])); ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="tip-card" style="grid-column: 1/-1; text-align: center;">
            <h3>No tips found in this category</h3>
            <p>Check back soon for more eco-friendly tips!</p>
            <a href="tips.php" class="btn btn-primary" style="margin-top: 1rem;">View All Tips</a>
        </div>
    <?php endif; ?>
</div>

<!-- Daily Tip Spotlight -->
<?php
// Get a random tip for spotlight
$stmt = $pdo->query("SELECT * FROM tips ORDER BY RAND() LIMIT 1");
$spotlightTip = $stmt->fetch();
if($spotlightTip):
?>
<div class="card" style="background: linear-gradient(135deg, #fff8e1, #ffecb3); border-left: 5px solid #ffd54f;">
    <h2 style="color: #2e7d32; margin-bottom: 0.5rem;">💡 Tip of the Day</h2>
    <h3 style="color: #ff9800;"><?php echo htmlspecialchars($spotlightTip['title']); ?></h3>
    <p style="font-size: 1rem; margin: 0.5rem 0;"><?php echo htmlspecialchars($spotlightTip['content']); ?></p>
    <small style="color: #888;">Category: <?php echo htmlspecialchars($spotlightTip['category']); ?></small>
</div>
<?php endif; ?>

<!-- Admin Section to Add Tips -->
<?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
    <div class="card">
        <h2 style="color: #2e7d32;">➕ Add New Tip (Admin)</h2>
        <form method="POST" action="api/add_tips.php">
            <input type="text" name="title" placeholder="Tip Title" required>
            <textarea name="content" rows="3" placeholder="Tip Content" required></textarea>
            <select name="category" required>
                <option value="Waste">♻️ Waste Reduction</option>
                <option value="Water">💧 Water Conservation</option>
                <option value="Nature">🌳 Nature & Trees</option>
                <option value="Energy">⚡ Energy Saving</option>
                <option value="Transport">🚗 Green Transport</option>
                <option value="Lifestyle">🌟 Sustainable Lifestyle</option>
            </select>
            <button type="submit" class="btn btn-primary">Add Tip</button>
        </form>
    </div>
<?php endif; ?>

<!-- Newsletter Signup -->
<div class="card" style="background: linear-gradient(135deg, #e8f5e9, #c8e6c9); text-align: center;">
    <h2 style="color: #2e7d32;">📧 Get Weekly Eco Tips</h2>
    <p>Subscribe to receive a new eco-tip in your inbox every week!</p>
    <form method="POST" action="subscribe.php" style="max-width: 400px; margin: 1rem auto;">
        <input type="email" name="email" placeholder="Your email address" required style="text-align: center;">
        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">Subscribe Now</button>
    </form>
</div>

<?php include 'components/footer.php'; ?>