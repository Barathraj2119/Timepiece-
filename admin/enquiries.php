<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect('login.php');

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM contacts WHERE id = ?")->execute([$id]);
    redirect('enquiries.php');
}

$enquiries = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Enquiries - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 250px; background: #1a1a2e; color: #fff; padding: 20px; }
        .admin-sidebar h2 { font-size: 22px; margin-bottom: 30px; }
        .admin-sidebar h2 i { color: #e94560; margin-right: 10px; }
        .admin-sidebar ul { list-style: none; }
        .admin-sidebar ul li { margin-bottom: 5px; }
        .admin-sidebar ul li a { display: block; padding: 12px 15px; color: #ccc; border-radius: 5px; transition: all 0.3s; }
        .admin-sidebar ul li a:hover, .admin-sidebar ul li a.active { background: #e94560; color: #fff; }
        .admin-sidebar ul li a i { margin-right: 10px; width: 20px; }
        .admin-content { flex: 1; padding: 30px; background: #f8f9fa; }
        .admin-header { margin-bottom: 30px; }
        .admin-header h1 { font-size: 28px; color: #1a1a2e; }
        .admin-table { width: 100%; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .admin-table table { width: 100%; border-collapse: collapse; }
        .admin-table th { background: #1a1a2e; color: #fff; padding: 15px; text-align: left; }
        .admin-table td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: top; }
        .admin-table tr:last-child td { border-bottom: none; }
        .enquiry-message { color: #666; font-size: 14px; max-width: 300px; }
        .btn-delete { background: #dc3545; color: #fff; padding: 6px 12px; border-radius: 3px; font-size: 13px; }
        .btn-delete:hover { background: #c82333; }
    </style>
</head>
<body>
<div class="admin-layout">
    <div class="admin-sidebar">
        <h2><i class="fas fa-clock"></i> TimePiece</h2>
        <ul>
            <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> Orders</a></li>
            <li><a href="enquiries.php" class="active"><i class="fas fa-envelope"></i> Enquiries</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    <div class="admin-content">
        <div class="admin-header">
            <h1>Customer Enquiries</h1>
        </div>
        <?php if (empty($enquiries)): ?>
            <p style="color:#666;">No enquiries yet.</p>
        <?php else: ?>
            <div class="admin-table">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($enquiries as $enquiry): ?>
                            <tr>
                                <td><?= htmlspecialchars($enquiry['name']) ?></td>
                                <td><a href="mailto:<?= htmlspecialchars($enquiry['email']) ?>" style="color:#e94560;"><?= htmlspecialchars($enquiry['email']) ?></a></td>
                                <td><?= htmlspecialchars($enquiry['phone'] ?: 'N/A') ?></td>
                                <td><div class="enquiry-message"><?= nl2br(htmlspecialchars($enquiry['message'])) ?></div></td>
                                <td><?= date('M d, Y', strtotime($enquiry['created_at'])) ?></td>
                                <td><a href="enquiries.php?delete=<?= $enquiry['id'] ?>" class="btn-delete" onclick="return confirm('Delete this enquiry?')"><i class="fas fa-trash"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
