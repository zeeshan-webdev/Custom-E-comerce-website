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
$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: products.php");
    exit();
}

$page_title = 'Edit Product';
include 'admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];

    if (empty($name) || $price <= 0) {
        $error = "Please fill in all required fields with valid values.";
    } else {
        $image_name = $product['image'];

        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../assets/images/';
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = uniqid() . '.' . $file_extension;
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);

            // Delete old image if exists
            if ($product['image'] && file_exists($upload_dir . $product['image'])) {
                unlink($upload_dir . $product['image']);
            }
        }

        $stmt = $db->prepare("UPDATE products SET name = ?, description = ?, price = ?, image = ?, stock_quantity = ? WHERE id = ?");
        $stmt->execute([$name, $description, $price, $image_name, $stock, $product_id]);

        header("Location: products.php");
        exit();
    }
}
?>

<div class="container">
    <h1>Edit Product</h1>

    <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post" action="edit-product.php?id=<?php echo $product_id; ?>" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Product Name *</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="price">Price *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo $product['price']; ?>" required>
        </div>
        <div class="form-group">
            <label for="stock">Stock Quantity</label>
            <input type="number" id="stock" name="stock" min="0" value="<?php echo $product['stock_quantity']; ?>">
        </div>
        <div class="form-group">
            <label for="image">Product Image (leave empty to keep current)</label>
            <input type="file" id="image" name="image" accept="image/*">
            <?php if ($product['image']): ?>
                <p>Current image: <img src="../assets/images/<?php echo $product['image']; ?>" alt="Current" style="width: 100px; height: 100px; object-fit: cover;"></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn">Update Product</button>
        <a href="products.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include 'admin_footer.php'; ?>