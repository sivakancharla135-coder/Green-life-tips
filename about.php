<?php
// ============================================
// about.php - Premium About Page (No Emojis)
// ============================================
session_start();
include 'config/db.php';
include 'components/header.php';

// Get statistics
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalTips = $pdo->query("SELECT COUNT(*) FROM tips")->fetchColumn();
$totalChallenges = $pdo->query("SELECT COUNT(*) FROM user_challenges WHERE status='completed'")->fetchColumn();
$totalPoints = $pdo->query("SELECT SUM(points) FROM users")->fetchColumn();
$totalCO2Saved = $totalPoints * 5;
?>

<style>
    /* Hero Section */
    .about-hero {
        background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 50%, #4caf50 100%);
        border-radius: 30px;
        padding: 4rem 2rem;
        margin-bottom: 3rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .about-hero::before {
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
    
    .about-hero-content {
        position: relative;
        z-index: 1;
    }
    
    .about-title {
        color: white;
        font-size: 3.5rem;
        margin-bottom: 1rem;
        font-weight: bold;
    }
    
    .about-subtitle {
        color: rgba(255,255,255,0.9);
        font-size: 1.2rem;
        max-width: 700px;
        margin: 0 auto;
    }
    
    /* Mission Vision Cards */
    .mission-vision-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 3rem;
    }
    
    .mission-card, .vision-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .mission-card::before, .vision-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #2e7d32, #ffd54f);
    }
    
    .mission-card:hover, .vision-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }
    
    .card-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }
    
    .card-title {
        color: #2e7d32;
        font-size: 1.5rem;
        margin-bottom: 1rem;
        font-weight: bold;
    }
    
    .card-text {
        color: #666;
        line-height: 1.6;
        margin-bottom: 1rem;
    }
    
    /* Stats Grid */
    .stats-premium-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    
    .stat-premium-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .stat-premium-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    .stat-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        display: inline-block;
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
    
    /* Timeline Section */
    .timeline-section {
        margin-bottom: 3rem;
    }
    
    .section-title {
        text-align: center;
        color: #2e7d32;
        font-size: 2rem;
        margin-bottom: 2rem;
        position: relative;
    }
    
    .section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 3px;
        background: #ffd54f;
        margin: 0.5rem auto 0;
    }
    
    .timeline {
        position: relative;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        width: 2px;
        height: 100%;
        background: #e0e0e0;
    }
    
    .timeline-item {
        margin-bottom: 2rem;
        position: relative;
    }
    
    .timeline-content {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        width: calc(50% - 30px);
        position: relative;
    }
    
    .timeline-item:nth-child(odd) .timeline-content {
        margin-left: auto;
    }
    
    .timeline-year {
        position: absolute;
        top: 20px;
        right: -80px;
        background: #2e7d32;
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-weight: bold;
        font-size: 0.9rem;
    }
    
    .timeline-item:nth-child(odd) .timeline-year {
        left: -80px;
        right: auto;
    }
    
    .timeline-dot {
        position: absolute;
        top: 25px;
        left: 50%;
        transform: translateX(-50%);
        width: 12px;
        height: 12px;
        background: #ffd54f;
        border-radius: 50%;
        border: 2px solid white;
        box-shadow: 0 0 0 3px #2e7d32;
    }
    
    .timeline-title {
        color: #2e7d32;
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
        font-weight: bold;
    }
    
    .timeline-text {
        color: #666;
        line-height: 1.5;
    }
    
    /* Team Section */
    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }
    
    .team-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        text-align: center;
    }
    
    .team-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    
    .team-image {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        padding: 2rem;
        position: relative;
    }
    
    .team-avatar {
        width: 120px;
        height: 120px;
        background: white;
        border-radius: 50%;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        font-weight: bold;
        color: #2e7d32;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .team-info {
        padding: 1.5rem;
    }
    
    .team-name {
        color: #2e7d32;
        font-size: 1.2rem;
        margin-bottom: 0.3rem;
        font-weight: bold;
    }
    
    .team-role {
        color: #ff9800;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }
    
    .team-bio {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.5;
    }
    
    /* Values Section */
    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }
    
    .value-card {
        text-align: center;
        padding: 2rem;
        background: white;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .value-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    .value-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }
    
    .value-title {
        color: #2e7d32;
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
        font-weight: bold;
    }
    
    .value-text {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.5;
    }
    
    /* CTA Section */
    .cta-premium {
        background: linear-gradient(135deg, #2e7d32, #1b5e20);
        border-radius: 20px;
        padding: 3rem;
        text-align: center;
        margin-top: 2rem;
    }
    
    .cta-title {
        color: white;
        font-size: 1.8rem;
        margin-bottom: 1rem;
    }
    
    .cta-text {
        color: rgba(255,255,255,0.9);
        margin-bottom: 1.5rem;
    }
    
    .btn-premium {
        display: inline-block;
        padding: 12px 30px;
        background: #ffd54f;
        color: #1b5e20;
        text-decoration: none;
        border-radius: 50px;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    
    .btn-premium:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        background: #ffb74d;
    }
    
    @media (max-width: 768px) {
        .about-title {
            font-size: 2rem;
        }
        
        .mission-vision-grid {
            grid-template-columns: 1fr;
        }
        
        .timeline::before {
            left: 30px;
        }
        
        .timeline-content {
            width: calc(100% - 60px);
            margin-left: 60px !important;
        }
        
        .timeline-year {
            position: relative;
            top: auto;
            right: auto;
            left: auto;
            display: inline-block;
            margin-bottom: 0.5rem;
        }
        
        .timeline-item:nth-child(odd) .timeline-year {
            left: auto;
        }
        
        .timeline-dot {
            left: 30px;
        }
    }
</style>

<!-- Hero Section -->
<div class="about-hero">
    <div class="about-hero-content">
        <h1 class="about-title">About EcoProject</h1>
        <p class="about-subtitle">Dedicated to creating a sustainable future through education, community engagement, and positive action.</p>
    </div>
</div>

<!-- Mission & Vision -->
<div class="mission-vision-grid">
    <div class="mission-card">
        <div class="card-icon">🎯</div>
        <h2 class="card-title">Our Mission</h2>
        <p class="card-text">EcoProject is dedicated to promoting environmental awareness and sustainable living. We believe that small actions can lead to big changes when we work together as a community.</p>
        <p class="card-text">Since our founding, we've helped thousands of individuals adopt eco-friendly habits and reduce their carbon footprint through practical guidance and supportive challenges.</p>
    </div>
    
    <div class="vision-card">
        <div class="card-icon">🌟</div>
        <h2 class="card-title">Our Vision</h2>
        <p class="card-text">To create a world where sustainable living is the norm, not the exception. We envision communities that thrive in harmony with nature, where every individual understands their impact and takes responsibility for our shared planet.</p>
        <p class="card-text">Through education, challenges, and community engagement, we're building a greener tomorrow for generations to come.</p>
    </div>
</div>

<!-- Impact Statistics -->
<div class="stats-premium-grid">
    <div class="stat-premium-card">
        <div class="stat-icon">👥</div>
        <div class="stat-number"><?php echo number_format($totalUsers); ?></div>
        <div class="stat-label">Active Members</div>
    </div>
    <div class="stat-premium-card">
        <div class="stat-icon">📚</div>
        <div class="stat-number"><?php echo number_format($totalTips); ?></div>
        <div class="stat-label">Eco Tips Published</div>
    </div>
    <div class="stat-premium-card">
        <div class="stat-icon">✅</div>
        <div class="stat-number"><?php echo number_format($totalChallenges); ?></div>
        <div class="stat-label">Challenges Completed</div>
    </div>
    <div class="stat-premium-card">
        <div class="stat-icon">🌍</div>
        <div class="stat-number"><?php echo number_format($totalCO2Saved); ?> kg</div>
        <div class="stat-label">CO2 Emissions Saved</div>
    </div>
</div>

<!-- Our Journey Timeline -->
<div class="timeline-section">
    <h2 class="section-title">Our Journey</h2>
    <div class="timeline">
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-year">2021</div>
                <h3 class="timeline-title">The Beginning</h3>
                <p class="timeline-text">EcoProject was founded with a simple mission: to make sustainable living accessible to everyone. Started as a small blog sharing eco-friendly tips.</p>
            </div>
        </div>
        
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-year">2022</div>
                <h3 class="timeline-title">Community Growth</h3>
                <p class="timeline-text">Launched our interactive challenges feature, allowing members to earn points and track their environmental impact. Community grew to over 1,000 members.</p>
            </div>
        </div>
        
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-year">2023</div>
                <h3 class="timeline-title">Expansion & Impact</h3>
                <p class="timeline-text">Expanded our platform with daily tips, leaderboards, and community features. Surpassed 10,000 completed challenges and 50,000 kg of CO2 saved.</p>
            </div>
        </div>
        
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-year">2024</div>
                <h3 class="timeline-title">Global Recognition</h3>
                <p class="timeline-text">Recognized as a leading platform for environmental education. Partnered with local organizations to host community cleanup events worldwide.</p>
            </div>
        </div>
    </div>
</div>

<!-- Core Values -->
<h2 class="section-title">Our Core Values</h2>
<div class="values-grid">
    <div class="value-card">
        <div class="value-icon">🤝</div>
        <h3 class="value-title">Community First</h3>
        <p class="value-text">We believe in the power of collective action. Together, we can achieve more than any individual alone.</p>
    </div>
    <div class="value-card">
        <div class="value-icon">📚</div>
        <h3 class="value-title">Education</h3>
        <p class="value-text">Knowledge is the foundation of change. We're committed to providing accurate, actionable information.</p>
    </div>
    <div class="value-card">
        <div class="value-icon">💚</div>
        <h3 class="value-title">Sustainability</h3>
        <p class="value-text">Every decision we make considers its long-term impact on our planet and future generations.</p>
    </div>
    <div class="value-card">
        <div class="value-icon">⚡</div>
        <h3 class="value-title">Action</h3>
        <p class="value-text">Ideas are powerful, but action creates change. We encourage members to take concrete steps toward sustainability.</p>
    </div>
</div>

<!-- Meet Our Team -->
<h2 class="section-title">Meet Our Team</h2>
<div class="team-grid">
    <div class="team-card">
        <div class="team-image">
            <div class="team-avatar">SG</div>
        </div>
        <div class="team-info">
            <h3 class="team-name">Sarah Green</h3>
            <div class="team-role">Founder & Director</div>
            <p class="team-bio">Environmental advocate with over 10 years of experience in sustainability education. Passionate about making eco-living accessible to all.</p>
        </div>
    </div>
    
    <div class="team-card">
        <div class="team-image">
            <div class="team-avatar">ME</div>
        </div>
        <div class="team-info">
            <h3 class="team-name">Mike Earth</h3>
            <div class="team-role">Environmental Scientist</div>
            <p class="team-bio">PhD in Environmental Science with expertise in climate change mitigation and renewable energy solutions. Leads our research initiatives.</p>
        </div>
    </div>
    
    <div class="team-card">
        <div class="team-image">
            <div class="team-avatar">EL</div>
        </div>
        <div class="team-info">
            <h3 class="team-name">Emma Leaf</h3>
            <div class="team-role">Community Manager</div>
            <p class="team-bio">Community engagement specialist who ensures every member feels supported and inspired on their eco-journey.</p>
        </div>
    </div>
    
    <div class="team-card">
        <div class="team-image">
            <div class="team-avatar">DW</div>
        </div>
        <div class="team-info">
            <h3 class="team-name">David Waters</h3>
            <div class="team-role">Content Director</div>
            <p class="team-bio">Creative storyteller dedicated to crafting engaging content that educates and inspires environmental action.</p>
        </div>
    </div>
</div>

<!-- Call to Action -->
<div class="cta-premium">
    <h2 class="cta-title">Join Our Community</h2>
    <p class="cta-text">Be part of a growing movement of individuals committed to making our planet healthier and more sustainable.</p>
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="dashboard.php" class="btn-premium">Go to Your Dashboard →</a>
    <?php else: ?>
        <a href="auth/register.php" class="btn-premium">Join the Movement →</a>
    <?php endif; ?>
</div>

<?php include 'components/footer.php'; ?>