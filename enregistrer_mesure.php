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

// Récupérer les données du formulaire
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

// Vérifier que le poids et la taille sont numériques
if (!is_numeric($poids) || !is_numeric($taille)) {
    $_SESSION['erreur_mesure'] = "Le poids et la taille doivent être des nombres.";
    header('Location: mesures.php');
    exit;
}

// Appeler le service pour vérifier les règles métier
$erreurs = validerMesure(
    $date_mesure,
    (float) $poids,
    (float) $taille,
    $commentaire
);

// S'il existe des erreurs, retourner au formulaire
if (!empty($erreurs)) {
    $_SESSION['erreur_mesure'] = implode(' ', $erreurs);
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