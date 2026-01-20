<?php
$page_title = 'Shopping Cart';
require_once 'includes/header.php';
?>

<div class="container">
    <h1>Your Shopping Cart</h1>
    <div id="cart-items"></div>
    <div class="cart-summary">
        <h2>Total: <span id="cart-total">$0.00</span></h2>
        <a href="checkout.php" class="btn">Proceed to Checkout</a>
        <a href="shop.php" class="btn btn-secondary">Continue Shopping</a>
    </div>
</div>

<style>
.cart-summary {
    margin-top: 2rem;
    text-align: center;
}

.cart-summary h2 {
    margin-bottom: 1rem;
}
</style>

<?php require_once 'includes/footer.php'; ?>