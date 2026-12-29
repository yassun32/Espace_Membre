<?php

session_start();

require_once "confing/database.php";

$id = $_SESSION['member_id'];

echo $id;

if (!isset($_SESSION['member_id'])) {
    header('Location: connexion.php');
    exit;
}

$sql = "SELECT * FROM members WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$user = $stmt->fetch();

?>





<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Mon profil</title>
</head>
<body>

    <h1>Mon profil</h1>

    <form action="profil.php" method="POST">

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label for="formation">Formation</label>
        <select id="formation" name="id_formation" required>
            <option value="">Choisir une formation</option>
            <option value="1">Développement web</option>
            <option value="2">Design graphique</option>
            <option value="3">Data</option>
            <option value="4">Cybersécurité</option>
        </select>

        <button type="submit" name="modifier">
            Modifier mon profil
        </button>

    </form>

    <p>Date de création du compte :</p>

    <p>Dernière connexion :</p>

    <a href="supprimer.php">Supprimer mon compte</a>

    <a href="logout.php">Se déconnecter</a>

    <a href="index.php">Retour à l'accueil</a>

</body>
</html>