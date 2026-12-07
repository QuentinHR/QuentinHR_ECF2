<?php

$host = '127.0.0.1';
$port = '3306';
$database = 'mon_coach_sante';
$username = 'root';
$password = ''; // À adapter selon l'installation

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Impossible de se connecter à la base de données.");
}

?>