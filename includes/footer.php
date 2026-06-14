    </main>
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3><i class="fas fa-clock"></i> TimePiece</h3>
                    <p>Your premium destination for quality timepieces. Discover watches that define your style.</p>
                </div>
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="products.php">Products</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="cart.php">Cart</a></li>
                        <li><a href="admin/login.php" target="_blank">Admin Login</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Categories</h3>
                    <ul>
                        <?php
                        try {
                            $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
                            while ($cat = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo '<li><a href="products.php?category=' . $cat['id'] . '">' . htmlspecialchars($cat['name']) . '</a></li>';
                            }
                        } catch (PDOException $e) {}
                        ?>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Watch Street, NY 10001</p>
                    <p><i class="fas fa-phone"></i> +1 234 567 890</p>
                    <p><i class="fas fa-envelope"></i> info@timepiece.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> TimePiece. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="assets/js/script.js"></script>
</body>
</html>
