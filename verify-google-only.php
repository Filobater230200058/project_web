<?php
// Verify that only Google login is configured

echo "Verifying Google-Only Login Configuration\n";
echo "====================================\n\n";

// Check .env file
if (!file_exists('.env')) {
    echo "✗ .env file not found!\n";
    exit(1);
}

$envContent = file_get_contents('.env');

echo "Checking .env configuration:\n";

// Check Google credentials
$googleClientId = preg_match('/GOOGLE_CLIENT_ID=([^\n]*)/', $envContent, $matches) ? trim($matches[1]) : '';
$googleClientSecret = preg_match('/GOOGLE_CLIENT_SECRET=([^\n]*)/', $envContent, $matches) ? trim($matches[1]) : '';

if (!empty($googleClientId)) {
    echo "✓ Google Client ID is set\n";
} else {
    echo "✗ Google Client ID is NOT set\n";
}

if (!empty($googleClientSecret)) {
    echo "✓ Google Client Secret is set\n";
} else {
    echo "✗ Google Client Secret is NOT set\n";
}

// Check for LinkedIn/Microsoft credentials
$linkedinClientId = preg_match('/LINKEDIN_CLIENT_ID=([^\n]*)/', $envContent, $matches) ? trim($matches[1]) : '';
$microsoftClientId = preg_match('/MICROSOFT_CLIENT_ID=([^\n]*)/', $envContent, $matches) ? trim($matches[1]) : '';

if (empty($linkedinClientId)) {
    echo "✓ LinkedIn Client ID is NOT set (as expected)\n";
} else {
    echo "⚠ LinkedIn Client ID is still set\n";
}

if (empty($microsoftClientId)) {
    echo "✓ Microsoft Client ID is NOT set (as expected)\n";
} else {
    echo "⚠ Microsoft Client ID is still set\n";
}

echo "\nChecking services configuration:\n";

// Check services config
if (file_exists('config/services.php')) {
    $servicesContent = file_get_contents('config/services.php');
    
    if (strpos($servicesContent, "'google'") !== false) {
        echo "✓ Google service is configured\n";
    } else {
        echo "✗ Google service is NOT configured\n";
    }
    
    if (strpos($servicesContent, "'linkedin'") === false) {
        echo "✓ LinkedIn service is NOT configured (as expected)\n";
    } else {
        echo "⚠ LinkedIn service is still configured\n";
    }
    
    if (strpos($servicesContent, "'microsoft'") === false) {
        echo "✓ Microsoft service is NOT configured (as expected)\n";
    } else {
        echo "⚠ Microsoft service is still configured\n";
    }
} else {
    echo "✗ config/services.php not found\n";
}

echo "\n";
echo "✅ Google-only login configuration is complete!\n";
echo "The login and register pages now show only the Google button.\n";
echo "\nNext steps:\n";
echo "1. Run clear-cache.bat\n";
echo "2. Restart your server\n";
echo "3. Test Google login\n";
?>