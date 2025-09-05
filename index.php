<?php
session_start();

require 'Flavors.php';
require 'Cart.php';
require 'functions.php';
require 'PaymentQueue.php';
require 'SearchHistory.php';


// Initialize classes
$flavors = new Flavors();
$cart = new Cart();

// Handle logout
if (isset($_POST['logout'])) {
    session_destroy(); // Destroy the current session
    header("Location: login.php"); // Redirect to login page
    exit(); // Ensure no further code is executed
}

// Handle form submission
$paymentMessage = handleFormSubmission($cart);

// Total amount calculation
$total = $cart->calculateTotal();

// Handle search
$searchQuery = '';
$filteredFlavors = $flavors->getAllFlavors();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $searchQuery = $_POST['search_query'];
    $filteredFlavors = $flavors->searchFlavors($searchQuery);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ice Cream Shop</title>
    <link rel="stylesheet" href="assets/styles_cart.css">
    <link rel="stylesheet" href="assets/styles_cart2.css">

</head>

<body>
    <div class="container">
        <!-- Logout Button -->
        <form method="POST" action="" class="logout-form">
            <button type="submit" name="logout" class="logout-button">Logout</button>
        </form>

        <!-- Flavors Section -->
        <div class="flavors-section">
            <h2>PRODUCT</h2>
            <form method="POST" action="">
                <input type="text" name="search_query" placeholder="Search Item..." class="search-bar"
                    value="<?php echo htmlspecialchars($searchQuery); ?>">
                <button type="submit" name="search">Search</button>
            </form>

            <?php $flavors->displayFlavorGroups($filteredFlavors); ?>
        </div>

        <!-- Cart Section -->
        <div class="cart-section">
            <h2>CART</h2>
            <div class="cart-items">
                <?php $cart->displayCartItems(); ?>
            </div>
            <h3>Total: ₱<?php echo number_format($total, 2); ?></h3>
            <form method="POST" action="">
                <input type="hidden" name="total" value="<?php echo $total; ?>">
                <input type="number" name="payment" placeholder="Enter payment amount" required>
                <button type="submit" name="confirm_payment">Confirm Payment</button>
            </form>
            <?php if ($paymentMessage): ?>
                <p><?php echo $paymentMessage; ?></p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>