<?php
$page_title = 'Home';
require_once 'includes/header.php';
require_once 'includes/db.php';
?>

<section class="hero">
    <div class="container">
        <h1>Welcome to <?php echo SITE_NAME; ?></h1>
        <p>Discover amazing products at great prices</p>
        <a href="shop.php" class="btn">Shop Now</a>
    </div>
</section>

<section class="featured-products">
    <div class="container">
        <h2>Featured Products</h2>
        <div class="product-grid">
            <?php
            $db = getDB();
            $stmt = $db->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 6");
            $products = $stmt->fetchAll();

            foreach ($products as $product) {
                $image = $product['image'] ? 'assets/images/' . $product['image'] : 'assets/images/placeholder.jpg';
                echo "
                <div class='product-card'>
                    <img src='{$image}' alt='{$product['name']}' class='product-image'>
                    <div class='product-info'>
                        <h3 class='product-name'>{$product['name']}</h3>
                        <p class='product-price'>\${$product['price']}</p>
                        <a href='product.php?id={$product['id']}' class='btn'>View Details</a>
                    </div>
                </div>
                ";
            }
            ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>