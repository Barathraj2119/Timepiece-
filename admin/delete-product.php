<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
if (!isAdmin()) redirect('login.php');

$id = (int)($_GET['id'] ?? 0);
$product = getProductById($id);

if ($product) {
    if ($product['image'] !== 'default.svg' && file_exists('../uploads/' . $product['image'])) {
        unlink('../uploads/' . $product['image']);
    }
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
}

redirect('products.php');
