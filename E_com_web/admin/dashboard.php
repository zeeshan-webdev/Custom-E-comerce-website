<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireAdminLogin();

$page_title = 'Dashboard';
include 'admin_header.php';

$db = getDB();

// Get some stats
$product_count = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$order_count = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$message_count = $db->query("SELECT COUNT(*) FROM contact_messages WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();
?>

<div class="container">
    <h1>Admin Dashboard</h1>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Products</h3>
            <p><?php echo $product_count; ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Orders</h3>
            <p><?php echo $order_count; ?></p>
        </div>
        <div class="stat-card">
            <h3>New Messages (7 days)</h3>
            <p><?php echo $message_count; ?></p>
        </div>
    </div>

    <div class="quick-actions">
        <h2>Quick Actions</h2>
        <a href="add-product.php" class="btn">Add New Product</a>
        <a href="products.php" class="btn">Manage Products</a>
        <a href="orders.php" class="btn">View Orders</a>
    </div>
</div>

<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    margin: 2rem 0;
}

.stat-card {
    background-color: #fff;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.stat-card h3 {
    margin-bottom: 1rem;
    color: #7f8c8d;
}

.stat-card p {
    font-size: 2rem;
    font-weight: bold;
    color: #3498db;
}

.quick-actions {
    margin-top: 3rem;
}

.quick-actions .btn {
    margin-right: 1rem;
    margin-bottom: 1rem;
}
</style>

<?php include 'admin_footer.php'; ?>