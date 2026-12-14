<?php

namespace appl;

use PDO;

class Db
{
    private static $pdo = null;

    public static function get()
    {
        if (self::$pdo === null) {
            $cfg = require __DIR__ . '/../config.php';
            self::$pdo = new PDO($cfg['dsn'], $cfg['user'], $cfg['password']);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }
        return self::$pdo;
    }
}