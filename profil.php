<?php
session_start();

if (!isset($_SESSION['member_id'])) {
    header('Location: connexion.php');
    exit;
}

require_once __DIR__ . '/confing/database.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id = $_SESSION['member_id'];
$error = '';
$success = $_SESSION['profil_message'] ?? '';
unset($_SESSION['profil_message']);

// Charger les informations du membre connecté.
$stmt = $pdo->prepare('SELECT nom, prenom, email, id_formation FROM members WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header('Location: connexion.php');
    exit;
}

$formations = $pdo->query('SELECT id, nom FROM formation ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC);
$_SESSION['profil_tokens'][$id] ??= bin2hex(random_bytes(32));
$token = $_SESSION['profil_tokens'][$id];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($submittedToken) || !hash_equals($token, $submittedToken)) {
        http_response_code(403);
        exit('Formulaire invalide. Rechargez votre profil.');
    }

    // Garder les valeurs saisies si un champ doit être corrigé.
    $user['nom'] = trim(filter_input(INPUT_POST, 'nom') ?: '');
    $user['prenom'] = trim(filter_input(INPUT_POST, 'prenom') ?: '');
    $user['email'] = trim(filter_input(INPUT_POST, 'email') ?: '');
    $user['id_formation'] = filter_input(INPUT_POST, 'id_formation', FILTER_VALIDATE_INT);

    if ($user['nom'] === '' || $user['prenom'] === '' || $user['email'] === '' || !$user['id_formation']) {
        $error = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Email invalide.';
    } elseif (!in_array($user['id_formation'], array_column($formations, 'id'))) {
        $error = 'Formation invalide.';
    } else {
        // Le membre peut garder son email, mais pas prendre celui d'un autre.
        $stmt = $pdo->prepare('SELECT id FROM members WHERE email = ? AND id <> ?');
        $stmt->execute([$user['email'], $id]);

        if ($stmt->fetch()) {
            $error = 'Cet email est déjà utilisé.';
        }
    }

    if ($error === '') {
        try {
            $sql = 'UPDATE members
                    SET nom = ?, prenom = ?, email = ?, id_formation = ?
                    WHERE id = ?';

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user['nom'], $user['prenom'], $user['email'], $user['id_formation'], $id]);

            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['profil_message'] = 'Profil mis à jour.';

            header('Location: profil.php', true, 303);
            exit;
        } catch (PDOException $e) {
            $error = ($e->errorInfo[1] ?? 0) === 1062
                ? 'Cet email est déjà utilisé.'
                : 'Impossible de modifier le profil.';
        }
    }
}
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

    <?php if ($error !== ''): ?>
        <p role="alert" style="color: #b91c1c"><?= htmlspecialchars($error) ?></p>
    <?php elseif ($success !== ''): ?>
        <p role="status" style="color: #047857"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form action="profil.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= $token ?>">

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label for="formation">Formation</label>
        <select id="formation" name="id_formation" required>
            <option value="">Choisir une formation</option>
            <?php foreach ($formations as $formation): ?>
                <option value="<?= (int) $formation['id'] ?>"
                    <?= $formation['id'] == $user['id_formation'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($formation['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" name="modifier">Modifier mon profil</button>
    </form>

    <p>Date de création du compte :</p>
    <p>Dernière connexion :</p>

    <a href="supprimer.php">Supprimer mon compte</a>
    <a href="logout.php">Se déconnecter</a>
    <a href="index.php">Retour à l'accueil</a>
</body>
</html>
