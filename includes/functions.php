<?php
require_once 'config.php';

function getCartCount() {
    global $pdo;
    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return (int)$stmt->fetchColumn();
    }
    return 0;
}

function getFeaturedProducts() {
    global $pdo;
    $stmt = $pdo->query("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.featured = 1 ORDER BY p.created_at DESC LIMIT 6");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllProducts($category_id = null) {
    global $pdo;
    if ($category_id) {
        $stmt = $pdo->prepare("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? ORDER BY p.created_at DESC");
        $stmt->execute([$category_id]);
    } else {
        $stmt = $pdo->query("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllCategories() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function productImageSrc($image, $path_prefix = '') {
    $filename = basename($image ?: '');

    if ($filename && file_exists(__DIR__ . '/../uploads/' . $filename)) {
        return $path_prefix . 'uploads/' . rawurlencode($filename);
    }

    if ($filename && file_exists(__DIR__ . '/../assets/images/' . $filename)) {
        return $path_prefix . 'assets/images/' . rawurlencode($filename);
    }

    return $path_prefix . 'uploads/default.svg';
}
