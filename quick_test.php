<?php
require_once 'vendor/autoload.php';
echo "Testing basic PHP...\n";

// Test 1: Check if files exist
echo "Files:\n";
echo "- LoginController: " . (file_exists('app/controllers/LoginController.php') ? 'EXISTS' : 'MISSING') . "\n";
echo "- Login template: " . (file_exists('app/views/auth/login.twig') ? 'EXISTS' : 'MISSING') . "\n";

// Test 2: Check config
echo "\nConfig:\n";
if (file_exists('config/config.php')) {
    include 'config/config.php';
    echo "DB_HOST: " . (defined('DB_HOST') ? DB_HOST : 'NOT DEFINED') . "\n";
    echo "DB_NAME: " . (defined('DB_NAME') ? DB_NAME : 'NOT DEFINED') . "\n";
} else {
    echo "Config file missing\n";
}

// Test 3: Try to load EloquentManager
echo "\nEloquentManager:\n";
require_once 'app/core/EloquentManager.php';
if (class_exists('App\Core\EloquentManager')) {
    echo "EloquentManager class exists\n";
    try {
        $manager = \App\Core\EloquentManager::getInstance();
        echo "EloquentManager instance created\n";
    } catch (Exception $e) {
        echo "EloquentManager error: " . $e->getMessage() . "\n";
    }
} else {
    echo "EloquentManager class NOT found\n";
}

// Test 4: Try database connection
echo "\nDatabase:\n";
try {
    $capsule = \App\Core\EloquentManager::getInstance();
    $pdo = $capsule->getConnection();
    echo "Database connection: SUCCESS\n";
    
    // Test query
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $result = $stmt->fetch();
    echo "Total users: " . $result['total'] . "\n";
    
} catch (Exception $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}

echo "\nTest complete!\n";
?>
