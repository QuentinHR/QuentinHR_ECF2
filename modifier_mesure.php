<?php

session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: utilisateurs/connexion.php');
    exit;
}

// Vérifier que l'identifiant de la mesure est présent
$id_mesure = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id_mesure || $id_mesure <= 0) {
    die("Identifiant de mesure invalide.");
}

// Connexion à la base de données
require_once __DIR__ . '/config/config.php';

// Récupérer uniquement une mesure appartenant à l'utilisateur connecté
$sql = "SELECT id_mesure, date_de_mesure, poids, taille, commentaire
        FROM mesures
        WHERE id_mesure = ?
        AND id_utilisateur = ?";

$requete = $pdo->prepare($sql);

$requete->execute([
    $id_mesure,
    $_SESSION['id_utilisateur']
]);

$mesure = $requete->fetch();

// Vérifier que la mesure existe
if (!$mesure) {
    die("Mesure introuvable ou accès non autorisé.");
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une mesure - Mon Coach Santé</title>
</head>
<body>

    <h1>Modifier ma mesure</h1>

    <form method="POST" action="enregistrer_modification_mesure.php">

        <input
            type="hidden"
            name="id_mesure"
            value="<?= (int) $mesure['id_mesure'] ?>"
        >

        <label>Date de la mesure :</label>
        <input
            type="date"
            name="date_de_mesure"
            value="<?= htmlspecialchars($mesure['date_de_mesure'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <br><br>

        <label>Poids (en kg) :</label>
        <input
            type="number"
            name="poids"
            step="0.01"
            min="20"
            max="350"
            value="<?= htmlspecialchars($mesure['poids'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <br><br>

        <label>Taille (en mètres) :</label>
        <input
            type="number"
            name="taille"
            step="0.01"
            min="0.50"
            max="2.50"
            value="<?= htmlspecialchars($mesure['taille'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <br><br>

        <label>Commentaire :</label>
        <br>

        <textarea name="commentaire" maxlength="500"><?= htmlspecialchars($mesure['commentaire'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

        <br><br>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <p>
        <a href="mesures.php">Retour à mes mesures</a>
    </p>

</body>
</html>