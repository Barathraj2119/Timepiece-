<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
if (!isAdmin()) redirect('login.php');

$products = $pdo->query("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin</title>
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
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .admin-header h1 { font-size: 28px; color: #1a1a2e; }
        .btn-add { background: #28a745; color: #fff; padding: 10px 20px; border-radius: 5px; }
        .btn-add:hover { background: #218838; }
        .btn-edit { background: #007bff; color: #fff; padding: 6px 12px; border-radius: 3px; font-size: 13px; }
        .btn-edit:hover { background: #0069d9; }
        .btn-delete { background: #dc3545; color: #fff; padding: 6px 12px; border-radius: 3px; font-size: 13px; }
        .btn-delete:hover { background: #c82333; }
        .admin-table { width: 100%; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .admin-table table { width: 100%; border-collapse: collapse; }
        .admin-table th { background: #1a1a2e; color: #fff; padding: 15px; text-align: left; }
        .admin-table td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .admin-table tr:last-child td { border-bottom: none; }
        .admin-table img { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
        .featured-badge { background: #ffc107; color: #856404; padding: 3px 8px; border-radius: 3px; font-size: 11px; font-weight: 600; }
    </style>
</head>
<body>
<div class="admin-layout">
    <div class="admin-sidebar">
        <h2><i class="fas fa-clock"></i> TimePiece</h2>
        <ul>
            <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="products.php" class="active"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> Orders</a></li>
            <li><a href="enquiries.php"><i class="fas fa-envelope"></i> Enquiries</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    <div class="admin-content">
        <div class="admin-header">
            <h1>Manage Products</h1>
            <a href="add-product.php" class="btn-add"><i class="fas fa-plus"></i> Add Product</a>
        </div>

        <?php if (empty($products)): ?>
            <p style="color:#666;">No products added yet.</p>
        <?php else: ?>
            <div class="admin-table">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><img src="<?= htmlspecialchars(productImageSrc($product['image'], '../')) ?>" alt=""></td>
                                <td><?= htmlspecialchars($product['name']) ?></td>
                                <td><?= htmlspecialchars($product['category_name']) ?></td>
                                <td>₹<?= number_format($product['price'], 2) ?></td>
                                <td><?= $product['featured'] ? '<span class="featured-badge">Featured</span>' : 'No' ?></td>
                                <td>
                                    <a href="edit-product.php?id=<?= $product['id'] ?>" class="btn-edit"><i class="fas fa-edit"></i></a>
                                    <a href="delete-product.php?id=<?= $product['id'] ?>" class="btn-delete" onclick="return confirm('Delete this product?')"><i class="fas fa-trash"></i></a>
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
