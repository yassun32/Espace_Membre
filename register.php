<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Inscription</title>
</head>
<body>

    <h1>Créer un compte</h1>

    <form action="register.php" method="POST">

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required>

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" minlength="8" required>

        <label for="formation">Formation</label>
        <select id="formation" name="id_formation" required>

            <option value="">Choisissez votre formation</option>
            <option value="1">Développement web</option>
            <option value="2">Design graphique</option>
            <option value="3">Data</option>
            <option value="4">Cybersécurité</option>

        </select>

        <button type="submit">S'inscrire</button>

    </form>

    <p>Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>

</body>
</html>