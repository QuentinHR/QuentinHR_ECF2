<?php

require_once __DIR__ . '/../services/calcul_imc.php';
require_once __DIR__ . '/../services/validation_mesure.php';

// Compteur de tests réussis
$tests_reussis = 0;
$tests_total = 0;

// Fonction pour vérifier un résultat
function verifierTest(string $nom, bool $resultat): void
{
    global $tests_reussis, $tests_total;

    $tests_total++;

    if ($resultat) {
        echo "[OK] " . $nom . PHP_EOL;
        $tests_reussis++;
    } else {
        echo "[ECHEC] " . $nom . PHP_EOL;
    }
}

// Test 1 : calcul de l'IMC
$resultat = calculerIMC(76, 1.75);

verifierTest(
    "Calcul de l'IMC",
    $resultat['imc'] === 24.8
);

// Test 2 : catégorie de l'IMC
verifierTest(
    "Catégorie IMC normale",
    $resultat['categorie'] === 'Corpulence normale'
);

// Test 3 : mesure valide
$erreurs = validerMesure(
    date('Y-m-d'),
    76,
    1.75,
    'Mesure de test'
);

verifierTest(
    "Validation d'une mesure correcte",
    count($erreurs) === 0
);

// Test 4 : poids inférieur à la limite autorisée
$erreurs = validerMesure(
    date('Y-m-d'),
    10,
    1.75,
    'Mesure invalide'
);

verifierTest(
    "Refus d'un poids inférieur à 20 kg",
    count($erreurs) > 0
);

// Test 5 : taille inférieure à la limite
$erreurs = validerMesure(
    date('Y-m-d'),
    76,
    0.40,
    'Taille invalide'
);

verifierTest(
    "Refus d'une taille inférieure à 0,50 m",
    count($erreurs) > 0
);

// Test 6 : date dans le futur
$date_future = (new DateTime('tomorrow'))->format('Y-m-d');

$erreurs = validerMesure(
    $date_future,
    76,
    1.75,
    'Date invalide'
);

verifierTest(
    "Refus d'une date future",
    count($erreurs) > 0
);

// Afficher le bilan
echo PHP_EOL;
echo "Résultat : $tests_reussis / $tests_total tests réussis." . PHP_EOL;

if ($tests_reussis !== $tests_total) {
    exit(1);
}

exit(0);