<?php
class Flavors
{
    private $flavors = [
        ["name" => "Happy Cone", "price" => 15, "image" => "image/hc.jpg"],
        ["name" => "Sweet Cone", "price" => 20, "image" => "image/sc.jpg"],
        ["name" => "Chocolate", "price" => 35, "image" => "image/cco.jpg"],
        ["name" => "Strawberry", "price" => 35, "image" => "image/strbry.jpg"],
        ["name" => "Caramel", "price" => 35, "image" => "image/crml.jpg"],
        ["name" => "Coke", "price" => 40, "image" => "image/ck.jpg"],
        ["name" => "Green Apple", "price" => 40, "image" => "image/ga.jpg"],
        ["name" => "Sakura Ichigo", "price" => 40, "image" => "image/si.jpg"],
        ["name" => "Caffe", "price" => 40, "image" => "image/cfe.jpg"],
        ["name" => "Mocha", "price" => 40, "image" => "image/mca.jpg"]
    ];

    public function getAllFlavors()
    {
        return $this->flavors;
    }

    public function searchFlavors($query)
    {
        return array_filter($this->flavors, function ($flavor) use ($query) {
            return stripos($flavor['name'], $query) !== false; // Case-insensitive search
        });
    }

    public function displayFlavorGroups($filteredFlavors)
    {
        $groups = [
            "Regular" => ["Happy Cone", "Sweet Cone"],
            "Sundae Blast" => ["Chocolate", "Strawberry", "Caramel"],
            "Floats" => ["Coke", "Green Apple", "Sakura Ichigo", "Caffe", "Mocha"]
        ];

        foreach ($groups as $groupName => $groupFlavors) {
            echo "<div class='flavor-group'><h3>{$groupName}</h3><div class='flavor-grid'>";
            foreach ($filteredFlavors as $flavor) {
                if (in_array($flavor['name'], $groupFlavors)) {
                    $this->displayFlavorItem($flavor);
                }
            }
            echo "</div></div>";
        }
    }

    private function displayFlavorItem($flavor)
    {
        echo "<div class='flavor-item'>
                <img src='" . htmlspecialchars($flavor['image']) . "' alt='" . htmlspecialchars($flavor['name']) . "'>
                <p><strong>Name:</strong> " . htmlspecialchars($flavor['name']) . "</p>
                <p><strong>Price:</strong> ₱" . number_format($flavor['price'], 2) . "</p>
                <form method='POST' action=''>
                    <input type='hidden' name='item_name' value='" . htmlspecialchars($flavor['name']) . "'>
                    <input type='hidden' name='item_price' value='" . htmlspecialchars($flavor['price']) . "'>
                    <button type='submit' name='add_to_cart' class='add-to-cart'>+</button>
                </form>
            </div>";
    }
}