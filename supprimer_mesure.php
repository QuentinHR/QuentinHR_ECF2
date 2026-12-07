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

// Vérifier l'identifiant de la mesure
$id_mesure = filter_input(INPUT_POST, 'id_mesure', FILTER_VALIDATE_INT);

if (!$id_mesure || $id_mesure <= 0) {
    die("Identifiant de mesure invalide.");
}

// Connexion à la base de données
require_once __DIR__ . '/config/config.php';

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
    die("Une erreur est survenue lors de la suppression.");

}

?>