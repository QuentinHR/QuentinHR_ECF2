<?php

// Démarrer la session
session_start();

// Indiquer que la réponse sera au format JSON
header('Content-Type: application/json; charset=utf-8');

/**
 * Envoie une réponse HTTP au format JSON puis arrête le script.
 *
 * @param int $code Code de statut HTTP (200, 401, 405, 500, etc.).
 * @param array $donnees Données à convertir au format JSON.
 *
 * @return void
 */
function repondreJSON(int $code, array $donnees): void

{
    http_response_code($code);

    echo json_encode(
        $donnees,
        JSON_UNESCAPED_UNICODE
    );

    exit;
}

// Vérifier la méthode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    repondreJSON(405, [
        'succes' => false,
        'message' => 'Méthode HTTP non autorisée.'
    ]);
}

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    repondreJSON(401, [
        'succes' => false,
        'message' => 'Vous devez être connecté.'
    ]);
}

// Charger la connexion à la base de données
require_once __DIR__ . '/../config/config.php';

// Charger le service de calcul de l'IMC
require_once __DIR__ . '/../services/calcul_imc.php';

try {

    // Récupérer uniquement les mesures de l'utilisateur connecté
    $sql = "SELECT id_mesure, date_de_mesure, poids, taille, commentaire
            FROM mesures
            WHERE id_utilisateur = ?
            ORDER BY date_de_mesure DESC";

    $requete = $pdo->prepare($sql);

    $requete->execute([
        $_SESSION['id_utilisateur']
    ]);

    $mesures = $requete->fetchAll();

    // Préparer les résultats
    $resultats = [];

    foreach ($mesures as $mesure) {

        // Calculer l'IMC côté serveur
        $imc = calculerIMC(
            (float) $mesure['poids'],
            (float) $mesure['taille']
        );

        $resultats[] = [
            'id_mesure' => (int) $mesure['id_mesure'],
            'date' => $mesure['date_de_mesure'],
            'poids' => (float) $mesure['poids'],
            'taille' => (float) $mesure['taille'],
            'imc' => $imc['imc'],
            'categorie' => $imc['categorie'],
            'commentaire' => $mesure['commentaire']
        ];
    }

    // Renvoyer les mesures au format JSON
    repondreJSON(200, [
        'succes' => true,
        'nombre' => count($resultats),
        'mesures' => $resultats
    ]);

} catch (Throwable $e) {

    // Enregistrer l'erreur sans exposer les détails à l'utilisateur
    error_log($e->getMessage());

    repondreJSON(500, [
        'succes' => false,
        'message' => 'Une erreur interne est survenue.'
    ]);
}

?>