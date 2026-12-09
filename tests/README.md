# Tests automatisés

## Objectif

Ces tests vérifient le bon fonctionnement des services métier de l'application Mon Coach Santé.

## Lancement des tests

Depuis la racine du projet, exécuter la commande :

```bash
php tests/run_tests.php
```

Sous Windows, si PHP n'est pas reconnu dans le terminal :

```bash
C:\xampp\php\php.exe tests/run_tests.php
```

## Tests réalisés

1. Vérification du calcul de l'IMC.
2. Vérification de la catégorie de l'IMC.
3. Acceptation d'une mesure valide.
4. Refus d'un poids inférieur à 20 kg.
5. Refus d'une taille inférieure à 0,50 m.
6. Refus d'une date future.

## Résultat

Les six tests automatisés sont exécutés avec succès.