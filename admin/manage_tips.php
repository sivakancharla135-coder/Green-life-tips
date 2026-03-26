<?php
// ============================================
// admin/manage_tips.php - Manage Tips
// ============================================
session_start();
include '../config/db.php';
include '../auth/auth_middleware.php';
require_admin();

$tips = $pdo->query("SELECT * FROM tips ORDER BY created_at DESC")->fetchAll();

include '../components/header.php';
?>

<h1 style="color: #2e7d32;">📝 Manage Tips</h1>

<div class="card">
    <h2>Add New Tip</h2>
    <form method="POST" action="../api/add_tips.php">
        <input type="text" name="title" placeholder="Tip Title" required>
        <textarea name="content" rows="3" placeholder="Tip Content" required></textarea>
        <select name="category">
            <option value="Waste">Waste Reduction</option>
            <option value="Water">Water Conservation</option>
            <option value="Nature">Nature & Trees</option>
            <option value="Energy">Energy Saving</option>
        </select>
        <button type="submit" class="btn btn-primary">Add Tip</button>
    </form>
</div>

<div class="card" style="margin-top: 2rem;">
    <h2>Existing Tips</h2>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #e8f5e9;">
                <th style="padding: 10px; text-align: left;">ID</th>
                <th style="padding: 10px; text-align: left;">Title</th>
                <th style="padding: 10px; text-align: left;">Category</th>
                <th style="padding: 10px; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($tips as $tip): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;"><?php echo $tip['id']; ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($tip['title']); ?></td>
                    <td style="padding: 10px;"><?php echo $tip['category']; ?></td>
                    <td style="padding: 10px;">
                        <a href="edit_tip.php?id=<?php echo $tip['id']; ?>" style="color: #2e7d32;">Edit</a> |
                        <a href="delete_tip.php?id=<?php echo $tip['id']; ?>" style="color: #d32f2f;" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../components/footer.php'; ?>