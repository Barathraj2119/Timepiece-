<?php require_once 'includes/config.php'; require_once 'includes/functions.php'; ?>
<?php include 'includes/header.php'; ?>

<section class="hero">
    <div class="container">
        <h1>Discover Your Perfect <span>TimePiece</span></h1>
        <p>Explore our premium collection of watches crafted for every style and occasion</p>
        <a href="products.php" class="btn btn-primary">Shop Now</a>
    </div>
</section>

<section class="features">
    <div class="container">
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-truck"></i>
                <h3>Free Shipping</h3>
                <p>Free shipping on all orders above ₹5000</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-shield-alt"></i>
                <h3>Secure Payment</h3>
                <p>100% secure payment processing</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-undo"></i>
                <h3>30-Day Returns</h3>
                <p>Easy returns within 30 days</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-headset"></i>
                <h3>24/7 Support</h3>
                <p>Dedicated customer support</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Featured Products</h2>
            <p>Our hand-picked selection of premium timepieces</p>
        </div>
        <div class="product-grid">
            <?php $featured = getFeaturedProducts(); ?>
            <?php if (empty($featured)): ?>
                <p style="grid-column: 1/-1; text-align: center; color: #666;">No featured products available.</p>
            <?php else: ?>
                <?php foreach ($featured as $product): ?>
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
    </div>
</section>

<?php include 'includes/footer.php'; ?>
