<?php
$host = "sql301.infinityfree.com";
$db   = "if0_41134301_revistaOnline";
$user = "if0_41134301";
$pass = "EbPGYNQmMue";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Conexiune baza de date esuata");
}
