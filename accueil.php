<?php

session_start();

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
</head>
<body>

    <h1>Mon Coach Santé</h1>

    <h2>Bonjour, <?= $pseudonyme ?> !</h2>

    <p>Bienvenue dans ton espace personnel.</p>

    <p>
        <a href="mesures.php">
            Accéder à mon historique des mesures
        </a>
    </p>

    <p>
    <a href="utilisateurs/deconnexion.php">
        Se déconnecter
    </a>
</p>

    <p>
        Ici, tu pourras suivre tes mesures,
        gérer tes objectifs et partager tes progrès.
    </p>

</body>
</html>