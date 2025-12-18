<?php
// Final verification script to confirm Google login is fixed

echo "Final Verification - Google Login Fix\n";
echo "===================================\n\n";

// Check if .env file exists
if (!file_exists('.env')) {
    echo "✗ .env file not found!\n";
    exit(1);
}

// Read the .env file
$envContent = file_get_contents('.env');

// Check if Google credentials are set
$clientIdPattern = '/GOOGLE_CLIENT_ID=([^\n]*)/';
$clientSecretPattern = '/GOOGLE_CLIENT_SECRET=([^\n]*)/';

$clientIdMatch = preg_match($clientIdPattern, $envContent, $clientIdMatches);
$clientSecretMatch = preg_match($clientSecretPattern, $envContent, $clientSecretMatches);

echo "Google credentials verification:\n";

$clientIdSet = false;
$clientSecretSet = false;

if ($clientIdMatch && !empty(trim($clientIdMatches[1])) && trim($clientIdMatches[1]) !== '') {
    echo "✓ Google Client ID is set\n";
    $clientIdSet = true;
} else {
    echo "✗ Google Client ID is NOT set\n";
}

if ($clientSecretMatch && !empty(trim($clientSecretMatches[1])) && trim($clientSecretMatches[1]) !== '') {
    echo "✓ Google Client Secret is set\n";
    $clientSecretSet = true;
} else {
    echo "✗ Google Client Secret is NOT set\n";
}

echo "\n";

if ($clientIdSet && $clientSecretSet) {
    echo "🎉 SUCCESS! Google login should now work!\n";
    echo "\nNext steps:\n";
    echo "1. Run clear-cache.bat\n";
    echo "2. Restart your server\n";
    echo "3. Test Google login - the error should be gone\n";
} else {
    echo "⚠️  Google login is NOT ready yet.\n";
    echo "\nWhat you need to do:\n";
    echo "1. Get your Google credentials from https://console.developers.google.com/\n";
    echo "2. Update your .env file with the credentials\n";
    echo "3. Run this verification again to confirm\n";
}

echo "\n";
?>