<?php

session_start();

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Espace Membre</title>
</head>
<body>

    <header>
        <h1>Espace Membre</h1>

        <nav>
            <a href="index.php">Accueil</a>
            <a href="register.php">Inscription</a>
            <a href="connexion.php">Connexion</a>
            <a href="profil.php">Mon profil</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Bienvenue <?= $_SESSION['nom']  ?>base notre centre de formation</h2>
            <p>Découvrez nos formations et développez vos compétences.</p>
        </section>

        <section>
            <h2>Nos formations</h2>

            <ul>
                <li>Développement web</li>
                <li>Design graphique</li>
                <li>Data</li>
                <li>Cybersécurité</li>
            </ul>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Espace Membre</p>
    </footer>

</body>
</html>