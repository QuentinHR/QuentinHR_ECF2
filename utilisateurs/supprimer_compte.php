<?php

session_start();

require_once __DIR__ . '/../services/csrf.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: connexion.php');
    exit;
}

// Autoriser uniquement les requêtes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../profil.php');
    exit;
}

// Vérifier le jeton CSRF
$token_csrf = $_POST['token_csrf'] ?? null;

if (!is_string($token_csrf) || !verifierTokenCSRF($token_csrf)) {
    $_SESSION['erreur_suppression_compte'] =
        "La vérification de sécurité a échoué. Réessaie.";

    header('Location: ../profil.php');
    exit;
}

// Récupérer le mot de passe envoyé
$mot_de_passe = $_POST['mot_de_passe'] ?? null;

if (!is_string($mot_de_passe) || $mot_de_passe === '') {
    $_SESSION['erreur_suppression_compte'] =
        "Tu dois saisir ton mot de passe actuel.";

    header('Location: ../profil.php');
    exit;
}

// Charger la connexion à la base de données
require_once __DIR__ . '/../config/config.php';

try {

    $pdo->beginTransaction();

    // Récupérer le mot de passe enregistré
    $sql = "SELECT mot_de_passe
            FROM utilisateurs
            WHERE id_utilisateur = ?
            FOR UPDATE";

    $requete = $pdo->prepare($sql);
    $requete->execute([$_SESSION['id_utilisateur']]);

    $utilisateur = $requete->fetch();

    // Vérifier que le compte existe et que le mot de passe est correct
    if (
        !$utilisateur ||
        !password_verify($mot_de_passe, $utilisateur['mot_de_passe'])
    ) {
        $pdo->rollBack();

        $_SESSION['erreur_suppression_compte'] =
            "Le mot de passe est incorrect. Le compte n'a pas été supprimé.";

        header('Location: ../profil.php');
        exit;
    }

    // Supprimer uniquement le compte de l'utilisateur connecté
    $sql = "DELETE FROM utilisateurs
            WHERE id_utilisateur = ?";

    $requete = $pdo->prepare($sql);
    $requete->execute([$_SESSION['id_utilisateur']]);

    if ($requete->rowCount() !== 1) {
        throw new RuntimeException("La suppression du compte a échoué.");
    }

    $pdo->commit();

    // Détruire la session après la suppression
    $_SESSION = [];
    session_destroy();

    // Rediriger vers la connexion
    header('Location: connexion.php');
    exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    $_SESSION['erreur_suppression_compte'] =
        "Une erreur est survenue. Le compte n'a pas pu être supprimé.";

    header('Location: ../profil.php');
    exit;
}

?>