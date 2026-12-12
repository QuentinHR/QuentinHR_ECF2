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
        $pseudonyme = trim($_POST['pseudonyme'] ?? '');
        $mot_de_passe = $_POST['mot_de_passe'] ?? '';
        $confirmation_mot_de_passe = $_POST['confirmation_mot_de_passe'] ?? '';

        $date_naissance = !empty($_POST['date_de_naissance'])
            ? $_POST['date_de_naissance']
            : null;

        $taille = !empty($_POST['taille_reference'])
            ? $_POST['taille_reference']
            : null;

            $date_naissance_invalide = false;

        if ($date_naissance !== null) {

            $date_objet = DateTime::createFromFormat(
                '!Y-m-d',
                $date_naissance
            );

            if (
                !$date_objet ||
                $date_objet->format('Y-m-d') !== $date_naissance ||
                $date_objet > new DateTime('today')
            ) {
            $date_naissance_invalide = true;
            }
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $message = "L'adresse e-mail est invalide.";

        } elseif (mb_strlen($email) > 254) {
            $message = "L'adresse e-mail est trop longue.";

        } elseif ($pseudonyme === '') {
            $message = "Le pseudonyme est obligatoire.";

        } elseif (mb_strlen($pseudonyme) > 50) {
            $message = "Le pseudonyme ne doit pas dépasser 50 caractères.";

        } elseif (strlen($mot_de_passe) < 8) {
            $message = "Le mot de passe doit contenir au moins 8 caractères.";

        } elseif ($mot_de_passe !== $confirmation_mot_de_passe) {
            $message = "Les deux mots de passe ne correspondent pas.";

        } elseif ($date_naissance_invalide) {
            $message = "La date de naissance est invalide ou située dans le futur.";

        } elseif (
            $taille !== null &&
            (!is_numeric($taille) || (float) $taille < 0.50 || (float) $taille > 2.50)
        ) {
            $message = "La taille doit être comprise entre 0,50 et 2,50 mètres.";

        } else {

            if ($taille !== null) {
                $taille = (float) $taille;
            }

            $mot_de_passe_hash = password_hash(
                $mot_de_passe,
                PASSWORD_DEFAULT
            );

            try {

                $sql = "INSERT INTO utilisateurs
                        (email, pseudonyme, mot_de_passe,
                         date_de_naissance, taille_reference)
                        VALUES (?, ?, ?, ?, ?)";

                $requete = $pdo->prepare($sql);

                $requete->execute([
                    $email,
                    $pseudonyme,
                    $mot_de_passe_hash,
                    $date_naissance,
                    $taille
                ]);

                // Connexion automatique après la création du compte
                session_regenerate_id(true);

                $_SESSION['id_utilisateur'] = (int) $pdo->lastInsertId();
                $_SESSION['pseudonyme'] = $pseudonyme;

                header('Location: ../accueil.php');
                exit;

            } catch (PDOException $e) {

                if ($e->getCode() === '23000') {
                    $message = "Cet e-mail ou ce pseudonyme est déjà utilisé.";
                } else {
                    error_log($e->getMessage());
                    $message = "Une erreur est survenue lors de l'inscription.";
                }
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
    <title>Inscription - Mon Coach Santé</title>

    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Créer un compte</h1>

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

        <label>Pseudonyme :</label>
        <input type="text" name="pseudonyme"
               maxlength="50" required>

        <label>Mot de passe :</label>
        <input type="password" name="mot_de_passe"
               minlength="8" required>

        <label>Confirmer le mot de passe :</label>
        <input
            type="password"
            name="confirmation_mot_de_passe"
            minlength="8"
            required
        >

        <label>Date de naissance :</label>
        <input type="date" name="date_de_naissance">

        <label>Taille de référence (en mètres) :</label>
        <input type="number" name="taille_reference"
               step="0.01">

        <button type="submit">Créer mon compte</button>

        <p>
        Tu as déjà un compte ?
            <a href="connexion.php">Se connecter</a>
        </p>

    </form>

</body>
</html>