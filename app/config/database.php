<?php

class database{
    private static $instance = null;
    private $pdo;

    private function __construct(){
        $host = 'localhost';
        $db   = 'match_laboral';
        $user = 'db_user';
        $pass = 'db_pass';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        $this->pdo = new PDO($dsn,$user,$pass,$options);

    }

    public static function getConnection(){
        if(self::$instance === null){
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }
}

?>