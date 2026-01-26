<?php
require_once 'vendor/autoload.php';
require_once 'config/config.php';

// Initialize Eloquent Manager
App\Core\EloquentManager::getInstance();

try {
    echo "Testing User model...\n";
    $user = new App\Models\User();
    echo "User model created successfully\n";
    
    $users = App\Models\User::all();
    echo "Found " . $users->count() . " users\n";
    
    if ($users->count() > 0) {
        $firstUser = $users->first();
        echo "First user: " . $firstUser->name . " (" . $firstUser->email . ")\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
?>
