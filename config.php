<?php

$host = "127.0.0.1";
$db_user = "root";
$db_pass = "";
$db_name = 'college_records';
$charset = 'utf8mb4';
$PDO_options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
$dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";

try {

    $pdo = new PDO($dsn, $db_user, $db_pass, $PDO_options);
} catch (PDOException $e) {
    die("Connection Failed:" . $e->getMessage());
}
