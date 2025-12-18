<?php
// Verify that social login credentials are set in .env file

echo "Verifying Social Login Credentials\n";
echo "================================\n\n";

// Load .env file
if (!file_exists('.env')) {
    echo "✗ .env file not found!\n";
    exit(1);
}

$envContent = file_get_contents('.env');

// Check each provider
$providers = [
    'GOOGLE' => ['GOOGLE_CLIENT_ID', 'GOOGLE_CLIENT_SECRET'],
    'LINKEDIN' => ['LINKEDIN_CLIENT_ID', 'LINKEDIN_CLIENT_SECRET'],
    'MICROSOFT' => ['MICROSOFT_CLIENT_ID', 'MICROSOFT_CLIENT_SECRET']
];

foreach ($providers as $provider => $credentials) {
    echo "Checking $provider credentials...\n";
    
    $allSet = true;
    foreach ($credentials as $credential) {
        // Extract the value
        if (preg_match('/' . $credential . '=([^\n]*)/', $envContent, $matches)) {
            $value = trim($matches[1]);
            if (empty($value) || strpos($value, 'YOUR_') !== false || strpos($value, 'your_') !== false) {
                echo "  ✗ $credential is not set or contains placeholder value\n";
                $allSet = false;
            } else {
                echo "  ✓ $credential is set\n";
            }
        } else {
            echo "  ✗ $credential not found in .env file\n";
            $allSet = false;
        }
    }
    
    if ($allSet) {
        echo "  ✓ $provider credentials are properly configured\n\n";
    } else {
        echo "  ⚠ $provider credentials need to be updated\n\n";
    }
}

echo "Verification complete.\n";
echo "If any credentials show as not set, please update them in your .env file.\n";
?>