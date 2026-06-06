<?php

namespace App;

use PDO;

class Database
{
    public static function connect()
    {
        return new PDO(
            'mysql:host=localhost;dbname=php_exam',
            'root',
            ''
        );
    }
}