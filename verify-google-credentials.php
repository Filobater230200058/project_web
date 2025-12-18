<?php
// Verify that Google credentials are set in .env file

echo "Verifying Google Credentials\n";
echo "========================\n\n";

// Load .env file
if (!file_exists('.env')) {
    echo "✗ .env file not found!\n";
    exit(1);
}

$envContent = file_get_contents('.env');

// Check Google credentials
echo "Checking Google credentials...\n";

$credentials = ['GOOGLE_CLIENT_ID', 'GOOGLE_CLIENT_SECRET'];

$allSet = true;
foreach ($credentials as $credential) {
    // Extract the value
    if (preg_match('/' . $credential . '=([^\n]*)/', $envContent, $matches)) {
        $value = trim($matches[1]);
        if (empty($value)) {
            echo "  ✗ $credential is empty\n";
            $allSet = false;
        } else {
            echo "  ✓ $credential is set (value: " . substr($value, 0, 10) . "...)\n";
        }
    } else {
        echo "  ✗ $credential not found in .env file\n";
        $allSet = false;
    }
}

if ($allSet) {
    echo "\n✓ Google credentials are properly configured!\n";
    echo "You should now be able to use Google login.\n";
} else {
    echo "\n⚠ Google credentials are not properly configured.\n";
    echo "Please update them in your .env file.\n";
}

echo "\nNext steps:\n";
echo "1. Run clear-cache.bat\n";
echo "2. Restart your server\n";
echo "3. Test Google login again\n";
?>