<?php

session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: utilisateurs/connexion.php');
    exit;
}

// Connexion à la base de données
require_once __DIR__ . '/config/config.php';

// Récupérer les informations actuelles
$sql = "SELECT email, pseudonyme, date_de_naissance, taille_reference
        FROM utilisateurs
        WHERE id_utilisateur = ?";

$requete = $pdo->prepare($sql);
$requete->execute([$_SESSION['id_utilisateur']]);

$utilisateur = $requete->fetch();

if (!$utilisateur) {
    die("Utilisateur introuvable.");
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon profil</title>
</head>
<body>

    <h1>Modifier mon profil</h1>

    <form method="POST" action="enregistrer_profil.php">

        <label>Pseudonyme :</label>
        <input
            type="text"
            name="pseudonyme"
            value="<?= htmlspecialchars($utilisateur['pseudonyme'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <br><br>

        <label>Adresse e-mail :</label>
        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($utilisateur['email'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <br><br>

        <label>Date de naissance :</label>
        <input
            type="date"
            name="date_de_naissance"
            value="<?= htmlspecialchars($utilisateur['date_de_naissance'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >

        <br><br>

        <label>Taille de référence (en mètres) :</label>
        <input
            type="number"
            name="taille_reference"
            step="0.01"
            min="0.50"
            max="2.50"
            value="<?= htmlspecialchars($utilisateur['taille_reference'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >

        <br><br>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <p>
        <a href="profil.php">Retour à mon profil</a>
    </p>

</body>
</html>