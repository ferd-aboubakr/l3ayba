<?php

namespace App\Core;

use Illuminate\Database\Capsule\Manager as Capsule;

class EloquentManager
{
    private static $instance = null;
    private $capsule;

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        require_once __DIR__ . '/../../config/config.php';
        
        $this->capsule = new Capsule();
        
        $this->capsule->addConnection([
            'driver' => 'mysql',
            'host' => DB_HOST,
            'database' => DB_NAME,
            'username' => DB_USER,
            'password' => DB_PASS,
            'charset' => DB_CHARSET,
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => null,
        ], 'default');
        
        $this->capsule->setAsGlobal();
        $this->capsule->bootEloquent();
    }

    private function __clone() {}
    
    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize singleton");
    }
    
    public function getConnection()
    {
        return $this->capsule->getConnection();
    }
}
