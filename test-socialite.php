<?php
// Test if Socialite is properly installed and can be used

require_once 'vendor/autoload.php';

echo "Testing Socialite Installation\n";
echo "=============================\n\n";

// Check if Socialite class exists
if (class_exists('Laravel\Socialite\SocialiteManager')) {
    echo "✓ SocialiteManager class found\n";
} else {
    echo "✗ SocialiteManager class NOT found\n";
}

// Check if Socialite facade exists
if (class_exists('Laravel\Socialite\Facades\Socialite')) {
    echo "✓ Socialite facade class found\n";
} else {
    echo "✗ Socialite facade class NOT found\n";
}

echo "\nTest complete.\n";
?>