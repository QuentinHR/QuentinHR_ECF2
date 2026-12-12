<?php

/**
 * Vérifie les données d'une mesure de santé.
 *
 * @param string $date Date de la mesure au format AAAA-MM-JJ.
 * @param float $poids Poids en kilogrammes.
 * @param float $taille Taille en mètres.
 * @param string $commentaire Commentaire facultatif.
 *
 * @return array<string, string> Erreurs associées à chaque champ.
 */
function validerMesure(
    string $date,
    float $poids,
    float $taille,
    string $commentaire
): array {

    $erreurs = [];

    // Vérifier le poids
    if ($poids < 20 || $poids > 350) {
        $erreurs['poids'] = "Le poids doit être compris entre 20 et 350 kg.";
    }

    // Vérifier la taille
    if ($taille < 0.50 || $taille > 2.50) {
        $erreurs['taille'] = "La taille doit être comprise entre 0,50 et 2,50 m.";
    }

    // Vérifier la date
    $date_objet = DateTime::createFromFormat('!Y-m-d', $date);

    if (
        !$date_objet ||
        $date_objet->format('Y-m-d') !== $date
    ) {
        $erreurs['date_de_mesure'] = "La date est invalide.";
    } elseif ($date_objet > new DateTime('today')) {
        $erreurs['date_de_mesure'] = "La date ne peut pas être dans le futur.";
    }

    // Vérifier le commentaire
    if (mb_strlen($commentaire) > 500) {
        $erreurs['commentaire'] = "Le commentaire ne doit pas dépasser 500 caractères.";
    }

    return $erreurs;
}

?>