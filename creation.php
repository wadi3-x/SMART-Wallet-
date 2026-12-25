<?php
require __DIR__ . '/setting.php';

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');

    $email = trim($_POST['email'] ?? '');

    $mdp = $_POST['password'] ?? ''; 
    

    if ($nom === '') $erreurs[] = 'Le nom est obligatoire.';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = 'Email invalide.';

    if (strlen($mdp) < 8) $erreurs[] = '8 caractères minimum.';


    if (!$erreurs) {

        $verif = $pdo->prepare('SELECT id FROM users WHERE email = :email');

        $verif->execute([':email' => $email]);

 
        if ($verif->fetch()) {

        $erreurs[] = 'Cet email est déjà utilisé.';

        } else {
            $pdo->prepare('INSERT INTO users (full_name, email, password) VALUES (:nom, :email, :mdp)')
    
            ->execute([
                    ':nom' => $nom,
                    ':email' => $email,
                    ':mdp' => password_hash($mdp, PASSWORD_DEFAULT)
                ]);
        
        
                header('Location: nx.php?inscrit=1');
            exit;
        }
    }
}

require __DIR__ . '/index.php';