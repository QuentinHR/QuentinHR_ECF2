<?php

session_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../services/csrf.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token_csrf = $_POST['token_csrf'] ?? null;

    if (!verifierTokenCSRF($token_csrf)) {

        $message = "La vérification de sécurité a échoué. Recharge la page et réessaie.";

    } else {

        $email = trim($_POST['email'] ?? '');
        $mot_de_passe = $_POST['mot_de_passe'] ?? '';

        if ($email === '' || $mot_de_passe === '') {

            $message = "Veuillez remplir tous les champs.";

        } else {

            $sql = "SELECT id_utilisateur, pseudonyme, mot_de_passe
                    FROM utilisateurs
                    WHERE email = ?";

            $requete = $pdo->prepare($sql);
            $requete->execute([$email]);

            $utilisateur = $requete->fetch();

            if ($utilisateur &&
                password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {

                session_regenerate_id(true);

                $_SESSION['id_utilisateur'] = $utilisateur['id_utilisateur'];
                $_SESSION['pseudonyme'] = $utilisateur['pseudonyme'];

                header('Location: ../accueil.php');
                exit;

            } else {

                $message = "Adresse e-mail ou mot de passe incorrect.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Mon Coach Santé</title>

    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Se connecter</h1>

    <?php if ($message !== ''): ?>
        <p class="alerte-erreur">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="POST">
    <input
        type="hidden"
        name="token_csrf"
        value="<?= htmlspecialchars(genererTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>"
    >

        <label>Adresse e-mail :</label>
        <input type="email" name="email" required>

        <label>Mot de passe :</label>
        <input type="password" name="mot_de_passe" required>

        <button type="submit">Se connecter</button>

        <p>
        Tu n'as pas encore de compte ?
            <a href="inscription.php">Créer un compte</a>
        </p>

    </form>

</body>
</html>