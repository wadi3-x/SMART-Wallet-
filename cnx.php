<?php
session_start();
require __DIR__ . '/setting.php';


$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $req = $pdo->prepare('SELECT * FROM users WHERE email = :email');

    $req->execute([':email' => trim($_POST['email'] ?? '')]);

    $user = $req->fetch();


    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        
        session_regenerate_id(true);

        $_SESSION['users_id'] = $user['id'];

        $_SESSION['users_nom'] = $user['full_name'];

        header('Location: dashboard.php');

        exit;

    }

    
    $erreur = 'Email ou mot de passe incorrect.';
}

require __DIR__ . '/nx.php';