<?php

$host = "127.0.0.1";
$username = "espace";
$password = "user123";
$database = "espace_membre";
$port = 3307;

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $conn = mysqli_connect($host, $username, $password, $database, (int) $port);
} catch (PDOException $e) {
    http_response_code(503);
    exit('{"error":"Connexion impossible. Vérifiez mysql-delivery, le port 3307 et DB_PASSWORD."}');
}