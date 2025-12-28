<?php
$host = 'localhost';
$dbname = 'finance_tracker';
$username = 'root'; // Измените на свои данные
$password = ''; // Измените на свои данные

global $pdo;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}
