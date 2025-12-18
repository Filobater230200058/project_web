<?php
// Verify that Google login is set up for any account

echo "Verifying Google Login Setup for Any Account\n";
echo "========================================\n\n";

// Check if .env file exists
if (!file_exists('.env')) {
    echo "✗ .env file not found!\n";
    exit(1);
}

$envContent = file_get_contents('.env');

// Check Google credentials
echo "Checking Google credentials:\n";

$clientIdPattern = '/GOOGLE_CLIENT_ID=([^\n]*)/';
$clientSecretPattern = '/GOOGLE_CLIENT_SECRET=([^\n]*)/';

$clientIdMatch = preg_match($clientIdPattern, $envContent, $clientIdMatches);
$clientSecretMatch = preg_match($clientSecretPattern, $envContent, $clientSecretMatches);

$clientIdSet = false;
$clientSecretSet = false;

if ($clientIdMatch && !empty(trim($clientIdMatches[1]))) {
    echo "✓ Google Client ID is set\n";
    $clientIdSet = true;
} else {
    echo "✗ Google Client ID is NOT set\n";
}

if ($clientSecretMatch && !empty(trim($clientSecretMatches[1]))) {
    echo "✓ Google Client Secret is set\n";
    $clientSecretSet = true;
} else {
    echo "✗ Google Client Secret is NOT set\n";
}

echo "\n";

if ($clientIdSet && $clientSecretSet) {
    echo "✅ Google credentials are properly configured!\n";
    echo "\nFor login with ANY Google account, make sure:\n";
    echo "1. Your Google app is set to 'External' in the OAuth consent screen\n";
    echo "2. Your Google app is published (not in testing)\n";
    echo "3. The redirect URI is exactly: http://localhost/auth/google/callback\n";
    echo "\nAfter these steps, you can login with ANY Google account!\n";
} else {
    echo "❌ Google login is NOT ready yet.\n";
    echo "\nTo fix this:\n";
    echo "1. Run setup-google-login.bat\n";
    echo "2. Enter your Google credentials\n";
    echo "3. Follow the instructions in GOOGLE_SETUP_INSTRUCTIONS.md\n";
    echo "4. Make sure your Google app is published\n";
}

echo "\n";
?>