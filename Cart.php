<?php
class Cart
{
    private $cartItems = [];
    private $itemHistory = [];

    public function __construct()
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function addItem($name, $price)
    {
        if (isset($this->cartItems[$name])) {
            $this->cartItems[$name]['quantity']++;
        } else {
            $this->cartItems[$name] = ['price' => $price, 'quantity' => 1];
        }

        // Push to history stack
        array_push($this->itemHistory, $name);
    }

    public function undoLastAdd()
    {
        // Undo the last added item using a stack
        if (!empty($this->itemHistory)) {
            $lastItem = array_pop($this->itemHistory);
            if ($this->cartItems[$lastItem]['quantity'] > 1) {
                $this->cartItems[$lastItem]['quantity']--;
            } else {
                unset($this->cartItems[$lastItem]);
            }
        }
    }

    public function calculateTotal()
    {
        $total = 0;
        foreach ($this->cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public function displayCartItems()
    {
        if (!empty($this->cartItems)) {
            foreach ($this->cartItems as $name => $item) {
                echo "<div class='cart-item'>
                        <span>" . htmlspecialchars($name) . "</span>
                        <span>₱" . number_format($item['price'], 2) . "</span>
                        <span>Quantity: <form method='POST' action=''>
                            <input type='number' name='quantity' value='" . $item['quantity'] . "' min='1'>
                            <input type='hidden' name='item_name' value='" . $name . "'>
                            <button type='submit' name='update_quantity'>Update</button>
                        </form></span>
                        <form method='POST' action=''>
                            <input type='hidden' name='item_name' value='" . $name . "'>
                            <button type='submit' name='remove_item'>Remove</button>
                        </form>
                    </div>";
            }
        } else {
            echo "<p>Your cart is empty.</p>";
        }
    }
    
    public function updateItemQuantity($name, $quantity)
    {
        if (isset($this->cartItems[$name])) {
            $this->cartItems[$name]['quantity'] = $quantity;
        }
    }

    public function removeItem($name)
    {
        if (isset($this->cartItems[$name])) {
            unset($this->cartItems[$name]);
        }
    }
}
?>
