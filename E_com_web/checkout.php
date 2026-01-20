<?php
$page_title = 'Checkout';
require_once 'includes/header.php';
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process the order
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($name) || empty($email) || empty($address)) {
        $error = "Please fill in all required fields.";
    } else {
        // Get cart from localStorage (this would be sent via AJAX in a real app)
        // For simplicity, we'll assume cart is sent as JSON in a hidden field
        $cart_json = $_POST['cart_data'] ?? '[]';
        $cart = json_decode($cart_json, true);

        if (empty($cart)) {
            $error = "Your cart is empty.";
        } else {
            $db = getDB();
            $total = 0;

            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            // Insert order
            $stmt = $db->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_amount) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $address, $total]);
            $order_id = $db->lastInsertId();

            // Insert order items
            $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($cart as $item) {
                $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            }

            // Clear cart (in a real app, this would be done via JavaScript)
            echo "<script>localStorage.removeItem('cart');</script>";

            $success = "Order placed successfully! Your order number is #" . $order_id;
        }
    }
}
?>

<div class="container">
    <h1>Checkout</h1>

    <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
        <a href="index.php" class="btn">Continue Shopping</a>
    <?php else: ?>
        <form method="post" action="checkout.php">
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone">
            </div>
            <div class="form-group">
                <label for="address">Shipping Address *</label>
                <textarea id="address" name="address" required></textarea>
            </div>
            <input type="hidden" id="cart_data" name="cart_data">
            <button type="submit" class="btn">Place Order</button>
        </form>
    <?php endif; ?>
</div>

<script>
// Populate cart data before submitting
document.querySelector('form').addEventListener('submit', function(e) {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    document.getElementById('cart_data').value = JSON.stringify(cart);
});
</script>

<?php require_once 'includes/footer.php'; ?>