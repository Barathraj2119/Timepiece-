<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
if (!isAdmin()) redirect('login.php');

$id = (int)($_GET['id'] ?? 0);
$product = getProductById($id);
if (!$product) {
    redirect('products.php');
}

$categories = getAllCategories();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $featured = isset($_POST['featured']) ? 1 : 0;
    $image = $product['image'];

    if (empty($name) || $category_id <= 0 || $price <= 0) {
        $error = 'Please fill in all required fields.';
    } else {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                if ($image !== 'default.svg' && file_exists('../uploads/' . $image)) {
                    unlink('../uploads/' . $image);
                }
                $image = uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $image);
            } else {
                $error = 'Invalid image format.';
            }
        }

        if (empty($error)) {
            $stmt = $pdo->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, image=?, featured=? WHERE id=?");
            $stmt->execute([$category_id, $name, $description, $price, $image, $featured, $id]);
            $product = getProductById($id);
            $success = 'Product updated successfully!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Admin</title>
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
        .form-card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); max-width: 600px; }
        .form-card .form-group { margin-bottom: 20px; }
        .form-card label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-card input, .form-card textarea, .form-card select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 15px; }
        .form-card input:focus, .form-card textarea:focus, .form-card select:focus { outline: none; border-color: #e94560; }
        .form-card textarea { height: 100px; resize: vertical; }
        .form-card .checkbox-group { display: flex; align-items: center; gap: 10px; }
        .form-card .checkbox-group input { width: auto; }
        .form-card .btn { background: #007bff; color: #fff; padding: 12px 30px; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; }
        .form-card .btn:hover { background: #0069d9; }
        .current-image { margin-bottom: 15px; }
        .current-image img { width: 100px; height: 100px; object-fit: cover; border-radius: 5px; }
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
            <h1>Edit Product</h1>
        </div>
        <div class="form-card">
            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Price *</label>
                    <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>
                </div>
                <div class="form-group">
                    <div class="current-image">
                        <img src="<?= htmlspecialchars(productImageSrc($product['image'], '../')) ?>" alt="">
                    </div>
                    <label>Change Image (leave empty to keep current)</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" name="featured" id="featured" <?= $product['featured'] ? 'checked' : '' ?>>
                        <label for="featured" style="margin:0;">Mark as Featured Product</label>
                    </div>
                </div>
                <button type="submit" class="btn"><i class="fas fa-save"></i> Update Product</button>
                <a href="products.php" style="display:inline-block;margin-left:10px;padding:12px 30px;background:#6c757d;color:#fff;border-radius:5px;font-weight:600;">Cancel</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
