<?php 

declare(strict_types = 1);

define('DB_HOST', getenv('DB_HOST') ?: 'db' );
define('DB_PORT', getenv('PORT') ?: '3306' );
define('DB_NAME', getenv('DB_NAME') ?: 'floradesk' );
define('DB_USER', getenv('DB_USER') ?: 'root' );
define('DB_PASS', getenv('DB_PASS') ?: 'root' );


if(session_status() === PHP_SESSION_NONE){

    session_start();
}


function getPdo(): PDO
{
    static $pdo = null;

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    if($pdo === null){
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        try {
            $pdo = new PDO($dsn , DB_USER , DB_PASS , $options);
            echo "Connected with optimized settings!";
            
        } catch (PDOException $e) {
            echo $e->getMessage();
            exit('cant connect to the database');
        }
    }

    return $pdo;
}