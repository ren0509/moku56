<?php
$host = 'todo_db';
$db   = 'tododb';
$user = 'todouser';
$pass = 'todopass';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo 'DB接続失敗: ' . $e->getMessage();
    exit;
}
session_start();
?>
