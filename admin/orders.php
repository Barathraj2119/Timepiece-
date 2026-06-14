<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect('login.php');

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['action'];
    $allowed = ['confirmed', 'shipped', 'delivered', 'cancelled'];
    if (in_array($status, $allowed)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }
    redirect('orders.php');
}

$orders = $pdo->query("SELECT o.*, u.name AS user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin</title>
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
        .admin-table td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .admin-table tr:last-child td { border-bottom: none; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-confirmed { background: #cce5ff; color: #004085; }
        .badge-shipped { background: #d4edda; color: #155724; }
        .badge-delivered { background: #d4edda; color: #155724; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }
        .action-btn { padding: 5px 10px; border-radius: 3px; font-size: 12px; font-weight: 600; color: #fff; margin: 2px; display: inline-block; }
        .action-confirm { background: #007bff; }
        .action-ship { background: #17a2b8; }
        .action-deliver { background: #28a745; }
        .action-cancel { background: #dc3545; }
        .action-btn:hover { opacity: 0.8; }
    </style>
</head>
<body>
<div class="admin-layout">
    <div class="admin-sidebar">
        <h2><i class="fas fa-clock"></i> TimePiece</h2>
        <ul>
            <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="orders.php" class="active"><i class="fas fa-shopping-bag"></i> Orders</a></li>
            <li><a href="enquiries.php"><i class="fas fa-envelope"></i> Enquiries</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    <div class="admin-content">
        <div class="admin-header">
            <h1>Manage Orders</h1>
        </div>
        <?php if (empty($orders)): ?>
            <p style="color:#666;">No orders placed yet.</p>
        <?php else: ?>
            <div class="admin-table">
                <table>
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= htmlspecialchars($order['user_name']) ?></td>
                                <td>₹<?= number_format($order['total_amount'], 2) ?></td>
                                <td><?= strtoupper($order['payment_method']) ?></td>
                                <td><span class="badge badge-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <?php if ($order['status'] === 'pending'): ?>
                                        <a href="orders.php?action=confirmed&id=<?= $order['id'] ?>" class="action-btn action-confirm">Confirm</a>
                                    <?php endif; ?>
                                    <?php if ($order['status'] === 'confirmed'): ?>
                                        <a href="orders.php?action=shipped&id=<?= $order['id'] ?>" class="action-btn action-ship">Ship</a>
                                    <?php endif; ?>
                                    <?php if ($order['status'] === 'shipped'): ?>
                                        <a href="orders.php?action=delivered&id=<?= $order['id'] ?>" class="action-btn action-deliver">Deliver</a>
                                    <?php endif; ?>
                                    <?php if ($order['status'] !== 'delivered' && $order['status'] !== 'cancelled'): ?>
                                        <a href="orders.php?action=cancelled&id=<?= $order['id'] ?>" class="action-btn action-cancel" onclick="return confirm('Cancel this order?')">Cancel</a>
                                    <?php endif; ?>
                                </td>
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
