<?php

/**
 * Calcule l'IMC et détermine sa catégorie.
 *
 * @param float $poids Poids en kilogrammes.
 * @param float $taille Taille en mètres.
 *
 * @return array{imc: float, categorie: string} IMC et catégorie correspondante.
 */
function calculerIMC(float $poids, float $taille): array
{
    if ($taille <= 0) {
        throw new InvalidArgumentException("La taille doit être supérieure à zéro.");
    }

    $imc = round($poids / ($taille ** 2), 1);

    if ($imc < 18.5) {
        $categorie = 'Insuffisance pondérale';
    } elseif ($imc < 25) {
        $categorie = 'Corpulence normale';
    } elseif ($imc < 30) {
        $categorie = 'Surpoids';
    } else {
        $categorie = 'Obésité';
    }

    return [
        'imc' => $imc,
        'categorie' => $categorie
    ];
}