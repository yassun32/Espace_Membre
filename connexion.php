<?php

session_start();

require_once "confing/database.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM members WHERE email = ?');

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['member_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];

        $stmt = $pdo->prepare(
            'INSERT INTO connexion (id_member) VALUES (?)'
        );

        $stmt->execute([$user['id']]);

        header('Location: profil.php');
        exit;
    }

    $error = 'Email ou mot de passe incorrect.';
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Connexion</title>
</head>
<body>

    <h1>Se connecter</h1>

    <form action="connexion.php" method="POST">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Se connecter</button>

    </form>

    <p>Pas encore inscrit ? <a href="register.php">Créer un compte</a></p>

</body>
</html>