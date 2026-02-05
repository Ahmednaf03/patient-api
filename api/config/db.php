<?php

$host = 'localhost';
$db   = 'hospital_records_db';      
$user = 'root';         
$pass = '';             
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // echo "Database connection established successfully.";
    // var_dump($pdo);
} catch (PDOException $e) {
    die(json_encode([
        'error' => 'DB connection failed',
        'message' => $e->getMessage()
    ]));
}
?>