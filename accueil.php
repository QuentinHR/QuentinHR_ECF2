<?php

session_start();
require_once __DIR__ . '/services/csrf.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: utilisateurs/connexion.php');
    exit;
}

$pseudonyme = htmlspecialchars(
    $_SESSION['pseudonyme'],
    ENT_QUOTES,
    'UTF-8'
);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Mon Coach Santé</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Mon Coach Santé</h1>

    <h2>Bonjour, <?= $pseudonyme ?> !</h2>

    <p>Bienvenue dans ton espace personnel.</p>

    <p>
        Ici, tu pourras suivre tes mesures,
        gérer tes objectifs et partager tes progrès.
    </p>

    <p>
        <a href="mesures.php">
            Accéder à mon historique des mesures
        </a>
    </p>


    <p>
        <a href="profil.php">
            Consulter mon profil
        </a>
    </p>


    <form method="POST" action="utilisateurs/deconnexion.php">

        <input
            type="hidden"
            name="token_csrf"
            value="<?= htmlspecialchars(genererTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>"
        >

        <button type="submit">
            Se déconnecter
        </button>

    </form>

</body>
</html>