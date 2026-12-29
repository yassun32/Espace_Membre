<?php
session_start();

if (!isset($_SESSION['member_id'])) {
    header('Location: connexion.php');
    exit;
}

$id = $_SESSION['member_id'];
$_SESSION['delete_tokens'][$id] ??= bin2hex(random_bytes(32));
$token = $_SESSION['delete_tokens'][$id];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $confirmation = $_POST['supprimer'] ?? '';
    if (!is_string($confirmation) || !hash_equals($token, $confirmation)) {
        http_response_code(403);
        exit('Confirmation invalide.');
    }

    require_once __DIR__ . '/confing/database.php';
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    try {
        $pdo->beginTransaction();
        $pdo->prepare('DELETE FROM connexion WHERE id_member = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM members WHERE id = ?')->execute([$id]);
        $pdo->commit();

        session_destroy();
        header('Location: connexion.php');
        exit;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $erreur = 'Erreur lors de la suppression du compte.';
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
    <p>Voulez-vous supprimer définitivement votre compte et votre historique de connexions ?</p>

    <?php if (isset($erreur)): ?>
        <p role="alert"><?= $erreur ?></p>
    <?php endif; ?>

    <form action="supprimer.php" method="POST">
        <button type="submit" name="supprimer" value="<?= $token ?>">Oui, supprimer</button>
        <a href="profil.php">Annuler</a>
    </form>
</body>
</html>
