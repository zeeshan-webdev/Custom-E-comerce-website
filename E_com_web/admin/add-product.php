<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireAdminLogin();

$page_title = 'Add Product';
include 'admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];

    if (empty($name) || $price <= 0) {
        $error = "Please fill in all required fields with valid values.";
    } else {
        $image_name = null;

        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../assets/images/';
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = uniqid() . '.' . $file_extension;
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
        }

        $db = getDB();
        $stmt = $db->prepare("INSERT INTO products (name, description, price, image, stock_quantity) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $image_name, $stock]);

        header("Location: products.php");
        exit();
    }
}
?>

<div class="container">
    <h1>Add New Product</h1>

    <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post" action="add-product.php" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Product Name *</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"></textarea>
        </div>
        <div class="form-group">
            <label for="price">Price *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required>
        </div>
        <div class="form-group">
            <label for="stock">Stock Quantity</label>
            <input type="number" id="stock" name="stock" min="0" value="0">
        </div>
        <div class="form-group">
            <label for="image">Product Image</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>
        <button type="submit" class="btn">Add Product</button>
        <a href="products.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include 'admin_footer.php'; ?>