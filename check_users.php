<?php
require_once 'vendor/autoload.php';
require_once 'app/core/EloquentManager.php';

echo "Checking users in database...\n";

try {
    // Initialize Eloquent
    $manager = \App\Core\EloquentManager::getInstance();
    
    // Get all users
    $users = \App\Models\User::all();
    
    echo "Total users: " . $users->count() . "\n\n";
    
    foreach ($users as $user) {
        echo "User ID: " . $user->id . "\n";
        echo "Email: " . $user->email . "\n";
        echo "Name: " . $user->name . "\n";
        echo "Role: " . $user->ROLE . "\n";
        echo "Has password: " . (isset($user->password_hash) ? 'YES' : 'NO') . "\n";
        echo "Password hash length: " . strlen($user->password_hash ?? '') . "\n";
        echo "---\n";
    }
    
    // Test specific user
    $testUser = \App\Models\User::where('email', 'admin@jobdating.com')->first();
    if ($testUser) {
        echo "\nAdmin user found!\n";
        echo "Testing password 'admin':\n";
        echo "Password verify result: " . (password_verify('admin', $testUser->password_hash) ? 'VALID' : 'INVALID') . "\n";
        
        echo "Testing password 'password':\n";
        echo "Password verify result: " . (password_verify('password', $testUser->password_hash) ? 'VALID' : 'INVALID') . "\n";
    } else {
        echo "\nAdmin user NOT found with email 'admin@jobdating.com'\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
?>
