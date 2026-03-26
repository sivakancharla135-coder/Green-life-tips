<?php
// ============================================
// admin/manage_challenges.php - Manage Challenges
// ============================================
session_start();
include '../config/db.php';
include '../auth/auth_middleware.php';
require_admin();

$challenges = $pdo->query("SELECT * FROM challenges ORDER BY created_at DESC")->fetchAll();

include '../components/header.php';
?>

<h1 style="color: #2e7d32;">🏆 Manage Challenges</h1>

<div class="card">
    <h2>Add New Challenge</h2>
    <form method="POST" action="../api/add_challenge.php">
        <input type="text" name="title" placeholder="Challenge Title" required>
        <textarea name="description" rows="3" placeholder="Description" required></textarea>
        <input type="number" name="points" placeholder="Points" required>
        <input type="date" name="end_date" required>
        <button type="submit" class="btn btn-primary">Add Challenge</button>
    </form>
</div>

<div class="card" style="margin-top: 2rem;">
    <h2>Existing Challenges</h2>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #e8f5e9;">
                <th style="padding: 10px; text-align: left;">ID</th>
                <th style="padding: 10px; text-align: left;">Title</th>
                <th style="padding: 10px; text-align: left;">Points</th>
                <th style="padding: 10px; text-align: left;">End Date</th>
                <th style="padding: 10px; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($challenges as $challenge): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;"><?php echo $challenge['id']; ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($challenge['title']); ?></td>
                    <td style="padding: 10px;"><?php echo $challenge['points']; ?></td>
                    <td style="padding: 10px;"><?php echo date('M d, Y', strtotime($challenge['end_date'])); ?></td>
                    <td style="padding: 10px;">
                        <a href="edit_challenge.php?id=<?php echo $challenge['id']; ?>" style="color: #2e7d32;">Edit</a> |
                        <a href="delete_challenge.php?id=<?php echo $challenge['id']; ?>" style="color: #d32f2f;" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../components/footer.php'; ?>