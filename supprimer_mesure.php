<?php

session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: utilisateurs/connexion.php');
    exit;
}

// Accepter uniquement les requêtes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mesures.php');
    exit;
}

// Charger les services
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/services/csrf.php';

// Vérifier le jeton CSRF
$token_csrf = $_POST['token_csrf'] ?? null;

if (!verifierTokenCSRF($token_csrf)) {
    $_SESSION['erreur_mesure'] = "La vérification de sécurité a échoué. Réessaie.";
    header('Location: mesures.php');
    exit;
}

// Vérifier l'identifiant de la mesure
$id_mesure = filter_input(INPUT_POST, 'id_mesure', FILTER_VALIDATE_INT);

if (!$id_mesure || $id_mesure <= 0) {
    $_SESSION['erreur_mesure'] = "Identifiant de mesure invalide.";
    header('Location: mesures.php');
    exit;
}

try {

    // Supprimer uniquement une mesure appartenant à l'utilisateur connecté
    $sql = "DELETE FROM mesures
            WHERE id_mesure = ?
            AND id_utilisateur = ?";

    $requete = $pdo->prepare($sql);

    $requete->execute([
        $id_mesure,
        $_SESSION['id_utilisateur']
    ]);

    header('Location: mesures.php');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    $_SESSION['erreur_mesure'] = "Une erreur est survenue lors de la suppression.";

    header('Location: mesures.php');
    exit;
}

?>