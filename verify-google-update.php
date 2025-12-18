<?php
// Verify that Google credentials have been added to .env file

echo "Verifying Google Credentials Update\n";
echo "================================\n\n";

// Load .env file
if (!file_exists('.env')) {
    echo "✗ .env file not found!\n";
    exit(1);
}

$envContent = file_get_contents('.env');

// Check Google credentials
echo "Checking Google credentials in .env file:\n\n";

$patterns = [
    'GOOGLE_CLIENT_ID' => '/GOOGLE_CLIENT_ID=([^\n]*)/',
    'GOOGLE_CLIENT_SECRET' => '/GOOGLE_CLIENT_SECRET=([^\n]*)/'
];

$allSet = true;

foreach ($patterns as $name => $pattern) {
    if (preg_match($pattern, $envContent, $matches)) {
        $value = trim($matches[1]);
        if (empty($value)) {
            echo "✗ $name: NOT SET (empty)\n";
            $allSet = false;
        } else {
            echo "✓ $name: SET (value: " . substr($value, 0, 30) . (strlen($value) > 30 ? "..." : "") . ")\n";
        }
    } else {
        echo "✗ $name: NOT FOUND in .env file\n";
        $allSet = false;
    }
}

echo "\n";

if ($allSet) {
    echo "🎉 SUCCESS! Google credentials have been set!\n";
    echo "\nNext steps:\n";
    echo "1. Run clear-cache.bat\n";
    echo "2. Restart your server\n";
    echo "3. Test Google login - the 'Missing required parameter: client_id' error should be gone\n";
} else {
    echo "⚠️  Google credentials are still not properly set.\n";
    echo "\nPlease:\n";
    echo "1. Double-click on update-google-credentials-simple.bat and enter your credentials\n";
    echo "   OR\n";
    echo "2. Manually edit the .env file following MANUAL_GOOGLE_UPDATE.md\n";
}

echo "\n";
?>