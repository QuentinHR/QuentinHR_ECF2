<?php

session_start();

require_once __DIR__ . '/../services/csrf.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: connexion.php');
    exit;
}

// Accepter uniquement les requêtes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../accueil.php');
    exit;
}

// Vérifier le jeton CSRF
$token_csrf = $_POST['token_csrf'] ?? null;

if (!verifierTokenCSRF($token_csrf)) {
    header('Location: ../accueil.php');
    exit;
}

// Vider les données de session
$_SESSION = [];

// Détruire la session
session_destroy();

// Retourner à la page de connexion
header('Location: connexion.php');
exit;

?>