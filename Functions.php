<?php
function handleFormSubmission($cart)
{
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['add_to_cart'])) {
            $itemName = $_POST['item_name'];
            $itemPrice = $_POST['item_price'];

            $itemExists = false;
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['name'] == $itemName) {
                    $item['quantity']++;
                    $itemExists = true;
                    break;
                }
            }

            if (!$itemExists) {
                $_SESSION['cart'][] = ['name' => $itemName, 'price' => $itemPrice, 'quantity' => 1];
            }
        } elseif (isset($_POST['remove_item'])) {
            $index = $_POST['item_index'];
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index
        } elseif (isset($_POST['update_quantity'])) {
            $index = $_POST['item_index'];
            $quantity = $_POST['quantity'];
            if ($quantity > 0) {
                $_SESSION['cart'][$index]['quantity'] = $quantity;
            } else {
                unset($_SESSION['cart'][$index]);
                $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index
            }
        } elseif (isset($_POST['confirm_payment'])) {
            // Payment processing logic
            $total = $_POST['total'];
            $payment = $_POST['payment'];

            if ($payment >= $total) {
                $change = $payment - $total;
                return "Payment processed successfully. Change: ₱" . number_format($change, 2);
            } else {
                return "Insufficient payment. Please enter a valid amount.";
            }
        }
    }
    return "";
}