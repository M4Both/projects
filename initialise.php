<?php

$host = '127.0.0.1';
$db   = 'uitgaven_tracker';
$user = 'bit_academy';
$pass = 'bit_academy';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    
    //echo "connected to the $db with version 5.7.26";
} catch (PDOException $e) {
    echo "connection failed:" . $e->getMessage();
}



const EURO = '&euro; ';
const POND = '&pound; ';
const RATE = 1.16;
define('ISPOND', isset($_GET['pond']));
