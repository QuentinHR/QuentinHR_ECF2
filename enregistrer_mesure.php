<?php

session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: utilisateurs/connexion.php');
    exit;
}

// Accepter uniquement les formulaires POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mesures.php');
    exit;
}

// Connexion à la base de données
require_once __DIR__ . '/config/config.php';

// Récupérer les données
$date_mesure = $_POST['date_de_mesure'] ?? '';
$poids = $_POST['poids'] ?? '';
$taille = $_POST['taille'] ?? '';
$commentaire = trim($_POST['commentaire'] ?? '');

// Vérifier la date
$date = DateTime::createFromFormat('!Y-m-d', $date_mesure);

if (!$date || $date->format('Y-m-d') !== $date_mesure
    || $date > new DateTime('today')) {
    $_SESSION['erreur_mesure'] = "La date de mesure est invalide.";
    header('Location: mesures.php');
    exit;
}

// Vérifier le poids
if (!is_numeric($poids) || $poids < 20 || $poids > 350) {
    $_SESSION['erreur_mesure'] = "Le poids doit être compris entre 20 et 350 kg.";
    header('Location: mesures.php');
    exit;
}

// Vérifier la taille
if (!is_numeric($taille) || $taille < 0.50 || $taille > 2.50) {
    $_SESSION['erreur_mesure'] = "La taille doit être comprise entre 0,50 m et 2,50 m.";
    header('Location: mesures.php');
    exit;
}

// Vérifier le commentaire
if (mb_strlen($commentaire) > 500) {
    $_SESSION['erreur_mesure'] = "Le commentaire ne doit pas dépasser 500 caractères.";
    header('Location: mesures.php');
    exit;
}

try {

    // Ajouter ou remplacer la mesure du même jour
    $sql = "INSERT INTO mesures
            (id_utilisateur, date_de_mesure, poids, taille, commentaire)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                poids = VALUES(poids),
                taille = VALUES(taille),
                commentaire = VALUES(commentaire)";

    $requete = $pdo->prepare($sql);

    $requete->execute([
        $_SESSION['id_utilisateur'],
        $date_mesure,
        number_format((float) $poids, 2, '.', ''),
        number_format((float) $taille, 2, '.', ''),
        $commentaire !== '' ? $commentaire : null
    ]);

    header('Location: mesures.php');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());
    $_SESSION['erreur_mesure'] = "Une erreur est survenue lors de l'enregistrement.";
    header('Location: mesures.php');
    exit;
}

?>