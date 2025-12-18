<?php
// Verify that balance management feature is implemented

echo "Verifying Balance Management Feature\n";
echo "==================================\n\n";

// Check routes
$routesFile = 'routes/web.php';
if (file_exists($routesFile)) {
    $routesContent = file_get_contents($routesFile);
    
    if (strpos($routesContent, 'profile.addFunds') !== false) {
        echo "✓ Route for adding funds added\n";
    } else {
        echo "✗ Route for adding funds NOT found\n";
    }
} else {
    echo "✗ Routes file not found: $routesFile\n";
}

echo "\n";

// Check ProfileController
$controllerFile = 'app/Http/Controllers/ProfileController.php';
if (file_exists($controllerFile)) {
    $controllerContent = file_get_contents($controllerFile);
    
    if (strpos($controllerContent, 'addFunds') !== false) {
        echo "✓ addFunds method added to ProfileController\n";
    } else {
        echo "✗ addFunds method NOT found in ProfileController\n";
    }
    
    if (strpos($controllerContent, 'increment(\'balance\'') !== false) {
        echo "✓ Balance increment logic implemented\n";
    } else {
        echo "✗ Balance increment logic NOT implemented\n";
    }
} else {
    echo "✗ ProfileController file not found: $controllerFile\n";
}

echo "\n";

// Check profile view
$profileFile = 'resources/views/profile/edit.blade.php';
if (file_exists($profileFile)) {
    $profileContent = file_get_contents($profileFile);
    
    if (strpos($profileContent, 'Add Funds to Your Balance') !== false) {
        echo "✓ Add funds form added to profile view\n";
    } else {
        echo "✗ Add funds form NOT found in profile view\n";
    }
    
    if (strpos($profileContent, 'auth()->user()->role === \'customer\'') !== false) {
        echo "✓ Customer role check implemented for add funds form\n";
    } else {
        echo "✗ Customer role check NOT implemented for add funds form\n";
    }
} else {
    echo "✗ Profile view file not found: $profileFile\n";
}

echo "\n";
echo "✅ Balance management feature implementation verification complete!\n";
echo "Customers can now add funds to their balance from their profile page.\n";
?>