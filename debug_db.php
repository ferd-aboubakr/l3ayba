<?php
require_once 'vendor/autoload.php';
require_once 'config/config.php';

try {
    echo "Testing database connection...\n";
    
    // Initialize Eloquent Manager
    App\Core\EloquentManager::getInstance();
    
    // Test connection
    $pdo = App\Core\EloquentManager::getInstance()->getConnection();
    echo "Database connection: SUCCESS\n";
    
    // Test query
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $result = $stmt->fetch();
    echo "Total users: " . $result['total'] . "\n";
    
    // Test first user
    $stmt = $pdo->query("SELECT id, email, ROLE FROM users LIMIT 1");
    $user = $stmt->fetch();
    if ($user) {
        echo "First user: ID=" . $user['id'] . ", Email=" . $user['email'] . ", Role=" . $user['ROLE'] . "\n";
    }
    
    // Test password hash
    $stmt = $pdo->query("SELECT password_hash FROM users WHERE email = 'admin@jobdating.com'");
    $hash = $stmt->fetch();
    if ($hash) {
        echo "Admin password hash exists: " . (isset($hash['password_hash']) ? 'YES' : 'NO') . "\n";
        echo "Hash length: " . strlen($hash['password_hash']) . "\n";
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
?>
