<?php

require_once __DIR__ ."/confing/database.php";

$error = '';

$nom = '';
$prenom = '';
$email = '';
$id_formation = '';


$stmt = $pdo->query("SELECT * FROM formation");

$formations = $stmt -> fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' ) {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $id_formation = filter_input(
        INPUT_POST, 'id_formation', FILTER_VALIDATE_INT
    );


        if (empty($nom) || empty($prenom) || empty($email)
        || empty($password) || empty($id_formation)) {

        $error = "Tous les champs sont obligatoires.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Email invalide.";

    } elseif (preg_match('/^.{8,}$/us', $password) !== 1) {

        $error = "Le mot de passe doit contenir au moins 8 caractères.";

    } elseif (!in_array($id_formation, array_column($formations, 'id'))) {

        $error = "Formation invalide.";

    } else {



        $stmt = $pdo->prepare(
            "SELECT id FROM members WHERE email = ?"
        );

        $stmt->execute([$email]);

        if ($stmt->fetch()) {

            $error = "Cet email est déjà utilisé.";

        } else {


            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO members
                    (nom, prenom, email, password, id_formation)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $nom,
                $prenom,
                $email,
                $hashedPassword,
                $id_formation
            ]);

            header("Location: connexion.php");
            exit;
        }
    }
}

error_reporting(E_ALL);
ini_set('display_errors', '1');

?>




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

    <?php if ($error !== ''): ?>

        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>

    <?php endif; ?>



    <form action="register.php" method="POST">

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom"
               value="<?= htmlspecialchars($nom) ?>" required>

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom"
               value="<?= htmlspecialchars($prenom) ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($email) ?>" required>

        <label for="password">Mot de passe</label>
        <input type="password" id="password"
               name="password" minlength="8" required>

        <label for="formation">Formation</label>

        <select id="formation" name="id_formation" required>

            <option value="">Choisir une formation</option>

            <?php foreach ($formations as $formation): ?>

                <option value="<?= (int) $formation['id'] ?>"
                    <?= $formation['id'] == $id_formation
                        ? 'selected' : '' ?>>

                    <?= htmlspecialchars($formation['nom']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">S'inscrire</button>

    </form>

    <p>
        Déjà inscrit ?
        <a href="connexion.php">Se connecter</a>
    </p>

</body>
</html>
