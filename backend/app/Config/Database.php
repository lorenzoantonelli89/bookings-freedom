<?php

namespace Config;

use CodeIgniter\Database\Config;

class Database extends Config
{
    public function __construct()
    {
        parent::__construct();
        
        $this->default = [
            'DSN'      => '',
            'hostname' => $_ENV['DB_HOST'],
            'username' => $_ENV['DB_USERNAME'],
            'password' => $_ENV['DB_PASSWORD'],
            'database' => $_ENV['DB_DATABASE'],
            'DBDriver' => 'MySQLi',
            'DBPrefix' => '',
            'pConnect' => false,
            'DBDebug'  => (ENVIRONMENT !== 'production'),
            'charset'  => 'utf8',
            'DBCollate' => 'utf8_general_ci',
            'swapPre'  => '',
            'encrypt'  => false,
            'compress' => false,
            'strictOn' => false,
            'failover' => [],
            'port'     => $_ENV['DB_PORT'] ?? 3306,
        ];
    }
} 