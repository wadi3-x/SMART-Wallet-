
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  



<form action="creation.php" method="POST">

    <label for="nom">Nom complet</label>
    <input
        type="text"
        id="nom"
        name="nom"
        placeholder="Entrez votre nom"
        required
    >

    <label for="email">Email</label>
    <input
        type="email"
        id="email"
        name="email"
        placeholder="Entrez votre email"
        required
    >

    <label for="password">Mot de passe</label>
    <input
        type="password"
        id="password"
        name="password"
        placeholder="Entrez votre mot de passe"
        required
        minlength="8"
    >

    <button type="submit">Créer un compte</button>
<?php foreach ($erreurs ?? [] as $e): ?>

    <p><?= htmlspecialchars($e) ?></p>
    
<?php endforeach; ?>
</form>
</body>
</html>







