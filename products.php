<?php require_once 'includes/config.php'; require_once 'includes/functions.php'; ?>
<?php
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$view_id = isset($_GET['view']) ? (int)$_GET['view'] : null;

$products = getAllProducts($category_id);
$categories = getAllCategories();

$selected_product = null;
if ($view_id) {
    $selected_product = getProductById($view_id);
}
?>
<?php include 'includes/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Our Collection</h1>
        <p>Browse our wide range of premium watches</p>
    </div>
</section>

<div class="container">
    <div class="products-layout">
        <aside class="sidebar">
            <h3>Categories</h3>
            <ul class="category-list">
                <li><a href="products.php" class="<?= !$category_id ? 'active' : '' ?>">All Products</a></li>
                <?php foreach ($categories as $cat): ?>
                    <li><a href="products.php?category=<?= $cat['id'] ?>" class="<?= $category_id == $cat['id'] ? 'active' : '' ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </aside>

        <div class="products-content">
            <?php if ($selected_product): ?>
                <div class="product-detail-card" style="background:#fff;border-radius:10px;padding:30px;box-shadow:0 2px 15px rgba(0,0,0,0.08);">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;">
                        <div>
                            <img src="<?= htmlspecialchars(productImageSrc($selected_product['image'])) ?>" alt="<?= htmlspecialchars($selected_product['name']) ?>" style="width:100%;border-radius:10px;" onerror="this.src='uploads/default.svg'">
                        </div>
                        <div>
                            <h2 style="font-size:28px;color:#1a1a2e;margin-bottom:10px;"><?= htmlspecialchars($selected_product['name']) ?></h2>
                            <span style="color:#e94560;font-weight:500;"><?= htmlspecialchars($selected_product['category_name']) ?></span>
                            <div style="font-size:32px;font-weight:700;color:#1a1a2e;margin:20px 0;">₹<?= number_format($selected_product['price'], 2) ?></div>
                            <p style="color:#666;margin-bottom:20px;line-height:1.8;"><?= nl2br(htmlspecialchars($selected_product['description'] ?: 'No description available.')) ?></p>
                            <button class="btn btn-primary add-to-cart" data-id="<?= $selected_product['id'] ?>"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
                            <a href="products.php" style="display:inline-block;margin-left:10px;padding:12px 30px;background:#f0f0f0;color:#333;border-radius:5px;font-weight:600;">Back to Products</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="product-grid">
                    <?php if (empty($products)): ?>
                        <p style="grid-column:1/-1;text-align:center;color:#666;">No products found in this category.</p>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="<?= htmlspecialchars(productImageSrc($product['image'])) ?>" alt="<?= htmlspecialchars($product['name']) ?>" onerror="this.src='uploads/default.svg'">
                                </div>
                                <div class="product-info">
                                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                                    <span class="product-category"><?= htmlspecialchars($product['category_name']) ?></span>
                                    <div class="product-price">₹<?= number_format($product['price'], 2) ?></div>
                                    <div class="product-actions">
                                        <button class="add-to-cart" data-id="<?= $product['id'] ?>"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
                                        <a href="products.php?view=<?= $product['id'] ?>" class="view-detail"><i class="fas fa-eye"></i></a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
