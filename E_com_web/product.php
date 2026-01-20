<?php
$page_title = 'Product Details';
require_once 'includes/header.php';
require_once 'includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: shop.php");
    exit();
}

$product_id = (int)$_GET['id'];
$db = getDB();
$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: shop.php");
    exit();
}

$image = $product['image'] ? 'assets/images/' . $product['image'] : 'assets/images/placeholder.jpg';
?>

<div class="container">
    <div class="product-detail">
        <div class="product-image">
            <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="product-info">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            <p><strong>Stock:</strong> <?php echo $product['stock_quantity']; ?> available</p>
            <button class="btn" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo $image; ?>')">Add to Cart</button>
            <a href="shop.php" class="btn btn-secondary">Back to Shop</a>
        </div>
    </div>
</div>

<style>
.product-detail {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-top: 2rem;
}

.product-detail img {
    width: 100%;
    height: auto;
    border-radius: 8px;
}

@media (max-width: 768px) {
    .product-detail {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>