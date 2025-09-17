<?php
namespace Lib;

use PDO;

class Connection
{
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . HOST_DB . ';dbname=' . DATABASE;
            $options = [
                PDO::ATTR_PERSISTENT => true,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ];
            self::$instance = new PDO($dsn, DB_USR, DB_PASS, $options);
        }
        return self::$instance;
    }
}
