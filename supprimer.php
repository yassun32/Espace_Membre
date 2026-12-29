<?php
session_start();

require_once "../config/database.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Traitement de la suppression
if (isset($_POST['supprimer'])) {

    $id = $_SESSION['user_id'];

    try {
        $sql = "DELETE FROM membres WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        session_unset();
        session_destroy();

        header("Location: connexion.php");
        exit;

    } catch (PDOException $e) {
        $erreur = "Erreur lors de la suppression du compte.";
    }
}
?>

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

        <?php if (isset($erreur)): ?>
            <p><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <form action="" method="POST">
            <button type="submit" name="supprimer">
                Oui, supprimer
            </button>

            <a href="profil.php">Annuler</a>
        </form>

    </body>

</html>