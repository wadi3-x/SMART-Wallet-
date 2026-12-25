<?php

session_start();

require __DIR__ . '/setting.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $req = $pdo->prepare(
        'SELECT * FROM membres WHERE email = :email'
    );

    $req->execute([
        ':email' => trim($_POST['email'] ?? '')
    ]);

    $membre = $req->fetch();

    if ($membre && password_verify(
        $_POST['password'] ?? '',
        $membre['password']
    )) {

        session_regenerate_id(true);

        $_SESSION['users_id'] = $membre['id'];
        $_SESSION['users_nom'] = $membre['name'];

        header('Location: index.php');
        exit;

    } else {

        $erreur = 'Email ou mot de passe incorrect.';

    }
}