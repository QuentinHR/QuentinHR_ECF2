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

// Charger la connexion à la base de données
require_once __DIR__ . '/config/config.php';

// Charger le service de validation
require_once __DIR__ . '/services/validation_mesure.php';
require_once __DIR__ . '/services/csrf.php';

// Vérifier le jeton CSRF
$token_csrf = $_POST['token_csrf'] ?? null;

if (!verifierTokenCSRF($token_csrf)) {
    $_SESSION['erreur_mesure'] = "La vérification de sécurité a échoué. Réessaie.";
    header('Location: mesures.php');
    exit;
}

// Récupérer les données
$id_mesure = filter_input(INPUT_POST, 'id_mesure', FILTER_VALIDATE_INT);
$date_mesure = $_POST['date_de_mesure'] ?? '';
$poids = $_POST['poids'] ?? '';
$taille = $_POST['taille'] ?? '';
$commentaire_brut = $_POST['commentaire'] ?? '';

if (!is_string($commentaire_brut)) {
    $_SESSION['erreur_mesure'] = "Le commentaire est invalide.";
    header('Location: mesures.php');
    exit;
}

$commentaire = trim($commentaire_brut);

// Vérifier l'identifiant
if (!$id_mesure || $id_mesure <= 0) {
    $_SESSION['erreur_mesure'] = "Identifiant de mesure invalide.";
    header('Location: mesures.php');
    exit;
}

// Vérifier que le poids et la taille sont numériques
if (!is_numeric($poids) || !is_numeric($taille)) {
    $_SESSION['erreur_mesure'] = "Le poids et la taille doivent être des nombres.";
    header('Location: mesures.php');
    exit;
}

// Appeler le service de validation
$erreurs = validerMesure(
    $date_mesure,
    (float) $poids,
    (float) $taille,
    $commentaire
);

// Afficher les éventuelles erreurs
if (!empty($erreurs)) {
    $_SESSION['erreur_mesure'] = implode(' ', $erreurs);
    header('Location: mesures.php');
    exit;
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
        $_SESSION['erreur_mesure'] = "Une mesure existe déjà pour cette date.";
        header('Location: mesures.php');
        exit;
    }

    error_log($e->getMessage());

    $_SESSION['erreur_mesure'] = "Une erreur est survenue lors de la modification.";
    header('Location: mesures.php');
    exit;
}

?>