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
$id_mesure = filter_input(INPUT_POST, 'id_mesure', FILTER_VALIDATE_INT);
$date_mesure = $_POST['date_de_mesure'] ?? '';
$poids = $_POST['poids'] ?? '';
$taille = $_POST['taille'] ?? '';
$commentaire = trim($_POST['commentaire'] ?? '');

// Vérifier l'identifiant
if (!$id_mesure || $id_mesure <= 0) {
    die("Identifiant de mesure invalide.");
}
// Vérifier la date
$date = DateTime::createFromFormat('!Y-m-d', $date_mesure);

if (!$date || $date->format('Y-m-d') !== $date_mesure
    || $date > new DateTime('today')) {
    die("La date de mesure est invalide.");
}

// Vérifier le poids
if (!is_numeric($poids) || $poids < 20 || $poids > 350) {
    die("Le poids doit être compris entre 20 et 350 kg.");
}

// Vérifier la taille
if (!is_numeric($taille) || $taille < 0.50 || $taille > 2.50) {
    die("La taille doit être comprise entre 0,50 m et 2,50 m.");
}

// Vérifier le commentaire
if (mb_strlen($commentaire) > 500) {
    die("Le commentaire ne doit pas dépasser 500 caractères.");
}

try {

    // Modifier uniquement une mesure appartenant à l'utilisateur connecté
    $sql = "UPDATE mesures
            SET date_de_mesure = ?,
                poids = ?,
                taille = ?,
                commentaire = ?
            WHERE id_mesure = ?
            AND id_utilisateur = ?";

    $requete = $pdo->prepare($sql);

    $requete->execute([
        $date_mesure,
        number_format((float) $poids, 2, '.', ''),
        number_format((float) $taille, 2, '.', ''),
        $commentaire !== '' ? $commentaire : null,
        $id_mesure,
        $_SESSION['id_utilisateur']
    ]);

    header('Location: mesures.php');
    exit;

} catch (PDOException $e) {

    // Vérifier si une mesure existe déjà à cette date
    if ($e->getCode() === '23000') {
        die("Une mesure existe déjà pour cette date.");
    }

    error_log($e->getMessage());
    die("Une erreur est survenue lors de la modification.");
}

?>