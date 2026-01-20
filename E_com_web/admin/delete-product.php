<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireAdminLogin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$product_id = (int)$_GET['id'];
$db = getDB();

// Get product info for image deletion
$stmt = $db->prepare("SELECT image FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if ($product) {
    // Delete image file if exists
    if ($product['image'] && file_exists('../assets/images/' . $product['image'])) {
        unlink('../assets/images/' . $product['image']);
    }

    // Delete product from database
    $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
}

header("Location: products.php");
exit();
?>