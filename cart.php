<?php require_once 'includes/config.php'; require_once 'includes/functions.php'; ?>

<?php
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['get_cart_count'])) {
    echo json_encode(['count' => getCartCount()]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Please login first', 'redirect' => 'login.php']);
        exit;
    }
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)($_POST['quantity'] ?? 1);
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$quantity, $user_id, $product_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $product_id, $quantity]);
    }
    echo json_encode(['success' => true, 'message' => 'Added to cart!']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $user_id = $_SESSION['user_id'];

    if ($quantity > 0) {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$quantity, $user_id, $product_id]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
    }
    echo json_encode(['success' => true]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_from_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    echo json_encode(['success' => true]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Please login first', 'redirect' => 'login.php']);
        exit;
    }
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("SELECT c.*, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll();

    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'message' => 'Cart is empty']);
        exit;
    }

    $total = 0;
    foreach ($cart_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, payment_method) VALUES (?, ?, 'pending', 'cod')");
        $stmt->execute([$user_id, $total]);
        $order_id = $pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($cart_items as $item) {
            $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
        }

        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Order placed successfully!', 'redirect' => 'cart.php?order_success=1']);
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Failed to place order.']);
        exit;
    }
}

header('Content-Type: text/html');

$cart_products = [];
$total = 0;
if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT c.*, p.name, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_products = $stmt->fetchAll();
    foreach ($cart_products as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}

$order_success = isset($_GET['order_success']);
?>
<?php include 'includes/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Shopping Cart</h1>
        <p>Review your items before checkout</p>
    </div>
</section>

<div class="container cart-container">
    <?php if ($order_success): ?>
        <div class="success-msg">
            <i class="fas fa-check-circle"></i>
            <h2>Order Placed Successfully!</h2>
            <p>Thank you for your purchase. We will process your order soon.</p>
            <a href="products.php" class="btn btn-primary" style="margin-top:20px;">Continue Shopping</a>
        </div>
    <?php elseif (!isLoggedIn()): ?>
        <div class="cart-empty">
            <i class="fas fa-shopping-cart"></i>
            <h2>Please Login</h2>
            <p>You need to login to view your cart.</p>
            <a href="login.php" class="btn btn-primary" style="margin-top:20px;">Login</a>
        </div>
    <?php elseif (empty($cart_products)): ?>
        <div class="cart-empty">
            <i class="fas fa-shopping-cart"></i>
            <h2>Your Cart is Empty</h2>
            <p>Looks like you haven't added any items yet.</p>
            <a href="products.php" class="btn btn-primary" style="margin-top:20px;">Shop Now</a>
        </div>
    <?php else: ?>
        <div class="cart-table">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_products as $item): ?>
                        <tr>
                            <td>
                                <div class="cart-product">
                                    <img src="<?= htmlspecialchars(productImageSrc($item['image'])) ?>" alt="<?= htmlspecialchars($item['name']) ?>" onerror="this.src='uploads/default.svg'">
                                    <span><?= htmlspecialchars($item['name']) ?></span>
                                </div>
                            </td>
                            <td>₹<?= number_format($item['price'], 2) ?></td>
                            <td>
                                <input type="number" class="qty-input" data-id="<?= $item['product_id'] ?>" value="<?= $item['quantity'] ?>" min="1">
                            </td>
                            <td>₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                            <td>
                                <button class="btn-remove" data-id="<?= $item['product_id'] ?>"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <h3>Cart Summary</h3>
            <div class="cart-total">Total: ₹<?= number_format($total, 2) ?></div>
            <button class="btn btn-primary" id="checkoutBtn"><i class="fas fa-credit-card"></i> Proceed to Checkout</button>
        </div>
    <?php endif; ?>
</div>

<script>
$(document).ready(function() {
    $('#checkoutBtn').click(function() {
        var btn = $(this);
        btn.prop('disabled', true).text('Processing...');
        $.ajax({
            url: 'cart.php',
            type: 'POST',
            data: { checkout: 1 },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    } else {
                        location.reload();
                    }
                } else {
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    } else {
                        showToast(response.message, 'error');
                        btn.prop('disabled', false).html('<i class="fas fa-credit-card"></i> Proceed to Checkout');
                    }
                }
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
