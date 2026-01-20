<?php
$page_title = 'Shop';
require_once 'includes/header.php';
require_once 'includes/db.php';
?>

<div class="container">
    <h1>Our Products</h1>
    <div class="product-grid">
        <?php
        $db = getDB();
        $stmt = $db->query("SELECT * FROM products ORDER BY name");
        $products = $stmt->fetchAll();

        if (empty($products)) {
            echo "<p>No products available at the moment.</p>";
        } else {
            foreach ($products as $product) {
                $image = $product['image'] ? 'assets/images/' . $product['image'] : 'assets/images/placeholder.jpg';
                echo "
                <div class='product-card'>
                    <img src='{$image}' alt='{$product['name']}' class='product-image'>
                    <div class='product-info'>
                        <h3 class='product-name'>{$product['name']}</h3>
                        <p class='product-price'>\${$product['price']}</p>
                        <button class='btn' onclick=\"addToCart({$product['id']}, '{$product['name']}', {$product['price']}, '{$image}')\">Add to Cart</button>
                        <a href='product.php?id={$product['id']}' class='btn btn-secondary'>View Details</a>
                    </div>
                </div>
                ";
            }
        }
        ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>