<?php
// Test script to help fix Google login issue

echo "Google Login Fix Test\n";
echo "====================\n\n";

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

echo "Current Google credentials status:\n";

if ($clientIdMatch && !empty(trim($clientIdMatches[1]))) {
    echo "✓ Google Client ID is set\n";
} else {
    echo "✗ Google Client ID is NOT set\n";
}

if ($clientSecretMatch && !empty(trim($clientSecretMatches[1]))) {
    echo "✓ Google Client Secret is set\n";
} else {
    echo "✗ Google Client Secret is NOT set\n";
}

echo "\nTo fix the issue:\n";
echo "1. Get your Google credentials from https://console.developers.google.com/\n";
echo "2. Update your .env file with the credentials\n";
echo "3. Run clear-cache.bat\n";
echo "4. Restart your server\n";

echo "\nExample of what your .env should look like:\n";
echo "GOOGLE_CLIENT_ID=1234567890-example.googleusercontent.com\n";
echo "GOOGLE_CLIENT_SECRET=G0oG1eSecr3tK3yHere\n";
?>