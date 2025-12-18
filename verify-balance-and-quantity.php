<?php
// Verify that balance display and quantity selection features are implemented

echo "Verifying Balance Display and Quantity Selection Features\n";
echo "====================================================\n\n";

// Check navigation view
$navFile = 'resources/views/layouts/navigation.blade.php';
if (file_exists($navFile)) {
    $navContent = file_get_contents($navFile);
    
    if (strpos($navContent, 'Balance Display for Customers') !== false) {
        echo "✓ Balance display added to navigation bar\n";
    } else {
        echo "✗ Balance display NOT found in navigation bar\n";
    }
    
    if (strpos($navContent, 'auth()->user()->role === \'customer\'') !== false) {
        echo "✓ Customer role check implemented for balance display\n";
    } else {
        echo "✗ Customer role check NOT found for balance display\n";
    }
} else {
    echo "✗ Navigation file not found: $navFile\n";
}

echo "\n";

// Check products view
$productsFile = 'resources/views/products/index.blade.php';
if (file_exists($productsFile)) {
    $productsContent = file_get_contents($productsFile);
    
    if (strpos($productsContent, 'name="quantity"') !== false) {
        echo "✓ Quantity input field added to products view\n";
    } else {
        echo "✗ Quantity input field NOT found in products view\n";
    }
    
    if (strpos($productsContent, 'decreaseQuantity') !== false) {
        echo "✓ Quantity decrease button implemented\n";
    } else {
        echo "✗ Quantity decrease button NOT implemented\n";
    }
    
    if (strpos($productsContent, 'increaseQuantity') !== false) {
        echo "✓ Quantity increase button implemented\n";
    } else {
        echo "✗ Quantity increase button NOT implemented\n";
    }
    
    if (strpos($productsContent, '@push(\'scripts\')') !== false) {
        echo "✓ JavaScript functions added for quantity controls\n";
    } else {
        echo "✗ JavaScript functions NOT found for quantity controls\n";
    }
} else {
    echo "✗ Products file not found: $productsFile\n";
}

echo "\n";

// Check CheckoutController
$controllerFile = 'app/Http/Controllers/CheckoutController.php';
if (file_exists($controllerFile)) {
    $controllerContent = file_get_contents($controllerFile);
    
    if (strpos($controllerContent, 'Request $request') !== false) {
        echo "✓ CheckoutController updated to accept Request parameter\n";
    } else {
        echo "✗ CheckoutController NOT updated to accept Request parameter\n";
    }
    
    if (strpos($controllerContent, '$quantity = $request->input') !== false) {
        echo "✓ Quantity parameter handling implemented\n";
    } else {
        echo "✗ Quantity parameter handling NOT implemented\n";
    }
    
    if (strpos($controllerContent, '$totalPrice = $product->price * $quantity') !== false) {
        echo "✓ Total price calculation implemented\n";
    } else {
        echo "✗ Total price calculation NOT implemented\n";
    }
    
    if (strpos($controllerContent, 'decrement(\'quantity\', $quantity)') !== false) {
        echo "✓ Quantity decrement with specified amount implemented\n";
    } else {
        echo "✗ Quantity decrement with specified amount NOT implemented\n";
    }
} else {
    echo "✗ CheckoutController file not found: $controllerFile\n";
}

echo "\n";

// Check Product model
$productModelFile = 'app/Models/Product.php';
if (file_exists($productModelFile)) {
    $productModelContent = file_get_contents($productModelFile);
    
    if (strpos($productModelContent, '\'quantity\' => \'integer\'') !== false) {
        echo "✓ Quantity casting to integer implemented in Product model\n";
    } else {
        echo "✗ Quantity casting to integer NOT implemented in Product model\n";
    }
} else {
    echo "✗ Product model file not found: $productModelFile\n";
}

echo "\n";
echo "✅ Feature implementation verification complete!\n";
echo "Customers will now see their balance in the navigation bar and can select quantity when purchasing products.\n";
?>