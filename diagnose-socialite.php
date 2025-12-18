<?php
// This script helps diagnose Socialite installation issues

require_once 'vendor/autoload.php';

echo "Socialite Diagnostic Script\n";
echo "==========================\n\n";

// Check if Socialite is installed
echo "1. Checking if Socialite is installed...\n";
if (class_exists('Laravel\Socialite\SocialiteManager')) {
    echo "   ✓ Socialite is installed\n";
} else {
    echo "   ✗ Socialite is NOT installed\n";
    echo "   Please run: composer require laravel/socialite\n";
    exit(1);
}

// Check if .env file exists
echo "\n2. Checking .env file...\n";
if (file_exists('.env')) {
    echo "   ✓ .env file exists\n";
    
    // Load .env file
    $env = file_get_contents('.env');
    
    // Check for socialite credentials
    $providers = ['GOOGLE', 'LINKEDIN', 'MICROSOFT'];
    foreach ($providers as $provider) {
        $clientId = $provider . '_CLIENT_ID';
        $clientSecret = $provider . '_CLIENT_SECRET';
        
        if (strpos($env, $clientId . '=') !== false && strpos($env, $clientSecret . '=') !== false) {
            echo "   ✓ $provider credentials found\n";
        } else {
            echo "   ⚠ $provider credentials NOT found (this may cause errors)\n";
        }
    }
} else {
    echo "   ✗ .env file does NOT exist\n";
}

echo "\n3. Diagnostic complete.\n";
echo "If you're still having issues, please make sure you've registered your application\n";
echo "with the respective providers and added the credentials to your .env file.\n";

?>