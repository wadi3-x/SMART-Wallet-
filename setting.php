<?php 

$host = "127.0.0.1";
$port = "3307";
$dbname = "money_tracker";
$username = "money_app";
$password = "app_dev_money_2026";

try {

    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    echo "Connexion réussie";

} catch (PDOException $e) {

    die("Erreur de connexion : " . $e->getMessage());

}




?>