<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Supprimer mon compte</title>
</head>
<body>

    <h1>Supprimer mon compte</h1>

    <p>Êtes-vous sûr de vouloir supprimer votre compte ?</p>

    <p>Votre profil et votre historique de connexions seront supprimés.</p>

    <p>Cette action est définitive.</p>

    <form action="supprimer.php" method="POST">

        <button type="submit" name="supprimer">
            Oui, supprimer
        </button>

        <a href="profil.php">Annuler</a>

    </form>

</body>
</html>