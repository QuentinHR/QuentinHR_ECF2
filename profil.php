<?php

session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: utilisateurs/connexion.php');
    exit;
}

// Connexion à la base de données
require_once __DIR__ . '/config/config.php';

// Récupérer les informations de l'utilisateur connecté
$sql = "SELECT
            email,
            pseudonyme,
            date_de_naissance,
            taille_reference,
            date_de_creation
        FROM utilisateurs
        WHERE id_utilisateur = ?";

$requete = $pdo->prepare($sql);
$requete->execute([$_SESSION['id_utilisateur']]);

$utilisateur = $requete->fetch();

// Vérifier que l'utilisateur existe
if (!$utilisateur) {
    die("Utilisateur introuvable.");
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Mon Coach Santé</title>
</head>
<body>

    <h1>Mon profil</h1>

    <p>
        <strong>Pseudonyme :</strong>
        <?= htmlspecialchars($utilisateur['pseudonyme'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        <strong>Adresse e-mail :</strong>
        <?= htmlspecialchars($utilisateur['email'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        <strong>Date de naissance :</strong>
        <?= htmlspecialchars($utilisateur['date_de_naissance'] ?? 'Non renseignée', ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        <strong>Taille :</strong>
        <?= htmlspecialchars($utilisateur['taille_reference'] ?? 'Non renseignée', ENT_QUOTES, 'UTF-8') ?>
        <?= $utilisateur['taille_reference'] !== null ? ' m' : '' ?>
    </p>

    <p>
        <strong>Date de création du compte :</strong>
        <?= htmlspecialchars($utilisateur['date_de_creation'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        <a href="modifier_profil.php">Modifier mon profil</a>
    </p>

    <p>
        <a href="accueil.php">Retour à l'accueil</a>
    </p>

</body>
</html>
