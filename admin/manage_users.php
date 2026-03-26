<?php
// ============================================
// admin/manage_users.php - Manage Users
// ============================================
session_start();
include '../config/db.php';
include '../auth/auth_middleware.php';
require_admin();

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

include '../components/header.php';
?>

<h1 style="color: #2e7d32;">👥 Manage Users</h1>

<div class="card">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #e8f5e9;">
                <th style="padding: 10px; text-align: left;">ID</th>
                <th style="padding: 10px; text-align: left;">Username</th>
                <th style="padding: 10px; text-align: left;">Email</th>
                <th style="padding: 10px; text-align: left;">Role</th>
                <th style="padding: 10px; text-align: left;">Points</th>
                <th style="padding: 10px; text-align: left;">Joined</th>
                <th style="padding: 10px; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $user): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;"><?php echo $user['id']; ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($user['username']); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($user['email']); ?></td>
                    <td style="padding: 10px;">
                        <span style="background: <?php echo $user['role'] == 'admin' ? '#ffd54f' : '#e8f5e9'; ?>; padding: 3px 10px; border-radius: 15px;">
                            <?php echo $user['role']; ?>
                        </span>
                    </td>
                    <td style="padding: 10px;"><?php echo $user['points']; ?></td>
                    <td style="padding: 10px;"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    <td style="padding: 10px;">
                        <a href="edit_user.php?id=<?php echo $user['id']; ?>" style="color: #2e7d32;">Edit</a> |
                        <a href="delete_user.php?id=<?php echo $user['id']; ?>" style="color: #d32f2f;" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../components/footer.php'; ?>