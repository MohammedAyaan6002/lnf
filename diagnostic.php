<?php
echo "<h1>Website Diagnostic</h1>";

// Test 1: PHP is working
echo "<h2>✅ PHP Test</h2>";
echo "PHP Version: " . phpversion() . "<br>";

// Test 2: Include files
echo "<h2>📁 Include Files Test</h2>";
try {
    require_once __DIR__ . '/includes/config.php';
    echo "✅ config.php loaded<br>";
    echo "APP_BASE_URL: " . APP_BASE_URL . "<br>";
} catch (Exception $e) {
    echo "❌ config.php error: " . $e->getMessage() . "<br>";
}

try {
    require_once __DIR__ . '/includes/db.php';
    echo "✅ db.php loaded<br>";
    echo "✅ Database connected successfully<br>";
} catch (Exception $e) {
    echo "❌ db.php error: " . $e->getMessage() . "<br>";
}

// Test 3: Check if required files exist
echo "<h2>📄 File Existence Test</h2>";
$requiredFiles = [
    'index.php',
    'includes/header.php',
    'includes/footer.php',
    'pages/login.php',
    'pages/register.php'
];

foreach ($requiredFiles as $file) {
    if (file_exists(__DIR__ . '/' . $file)) {
        echo "✅ $file exists<br>";
    } else {
        echo "❌ $file missing<br>";
    }
}

// Test 4: Current directory info
echo "<h2>📍 Directory Info</h2>";
echo "Current Directory: " . __DIR__ . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Request URI: " . $_SERVER['REQUEST_URI'] . "<br>";

echo "<h2>🔗 Test Links</h2>";
echo '<a href="' . APP_BASE_URL . '/index.php">Home</a><br>';
echo '<a href="' . APP_BASE_URL . '/pages/login.php">Login</a><br>';
echo '<a href="' . APP_BASE_URL . '/pages/register.php">Register</a><br>';
?>
