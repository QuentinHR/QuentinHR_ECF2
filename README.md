# Mon Coach Santé

## Présentation du projet

Mon Coach Santé est une application web de suivi personnel des mesures de santé.

Elle permet à un utilisateur de créer un compte, de se connecter et de suivre l'évolution de ses mesures corporelles au fil du temps.

Ce projet est réalisé dans le cadre de l'Évaluation en Cours de Formation (ECF) du titre professionnel Développeur Web et Web Mobile.

## Fonctionnalités développées

- Création d'un compte utilisateur.
- Connexion et déconnexion sécurisées.
- Consultation et modification du profil.
- Ajout d'une mesure.
- Consultation de l'historique des mesures.
- Modification d'une mesure.
- Suppression d'une mesure.
- Calcul automatique de l'IMC.
- Affichage de la catégorie correspondant à l'IMC.
- Remplacement automatique d'une mesure lorsqu'une mesure existe déjà pour la même date.

## Technologies utilisées

- PHP natif
- MariaDB
- HTML
- CSS
- JavaScript
- PDO
- API REST au format JSON

## Sécurité

- Mots de passe protégés avec `password_hash()`.
- Vérification des mots de passe avec `password_verify()`.
- Requêtes SQL préparées avec PDO.
- Protection contre les attaques CSRF.
- Échappement des données affichées avec `htmlspecialchars()`.
- Vérification des données côté serveur.
- Contrôle des droits d'accès aux mesures.
- Gestion des sessions PHP.

## Prérequis

Pour exécuter le projet, il faut disposer de :

- Windows 10 ou 11 (ou environnement compatible).
- XAMPP avec Apache et PHP.
- MariaDB.
- DBeaver ou un autre outil de gestion de base de données.
- Un navigateur web.

## Installation

1. Installer et démarrer Apache depuis XAMPP.
2. Installer et démarrer MariaDB.
3. Copier le dossier `mon_coach_sante` dans le dossier `htdocs` de XAMPP.
4. Créer une base de données nommée `mon_coach_sante`.
5. Importer la structure SQL de la base de données.
6. Copier le fichier `config/config.example.php` vers `config/config.php`.
    Le fichier `config/config.php` doit être créé à partir de `config/config.example.php`, puis adapté avec les identifiants de connexion MariaDB de l'environnement utilisé.
7. Renseigner les paramètres de connexion à MariaDB dans `config/config.php`.

## Lancement de l'application

Ouvrir un navigateur et accéder à l'adresse :

http://localhost/mon_coach_sante/

Créer un compte utilisateur pour commencer à utiliser l'application.

## Tests automatisés

Les tests automatisés peuvent être exécutés depuis la racine du projet avec la commande :

```bash
php tests/run_tests.php
```

Les tests vérifient notamment le calcul de l'IMC et la validation des mesures.

## API REST

### Récupération de l'historique des mesures

**Route :** `GET /mon_coach_sante/api/mesures.php`

**Description :**

Permet de récupérer l'ensemble des mesures de l'utilisateur actuellement connecté.

**Authentification :**

Une session utilisateur active est obligatoire.

**Réponse en cas de succès :**

Code HTTP : `200 OK`

Les données sont retournées au format JSON. Chaque mesure contient notamment :

- La date de la mesure.
- Le poids.
- La taille.
- L'IMC calculé côté serveur.
- La catégorie de l'IMC.

**Réponses en cas d'erreur :**

- `401 Unauthorized` : utilisateur non connecté.
- `405 Method Not Allowed` : méthode HTTP non autorisée.
- `500 Internal Server Error` : erreur interne du serveur.

**Exemple d'utilisation :**

```javascript
fetch('/mon_coach_sante/api/mesures.php')
    .then(response => response.json())
    .then(data => console.log(data));
```

## Résultats des tests

Le projet dispose de tests automatisés portant sur les règles métier.

Les tests vérifient notamment :

- Le calcul de l'IMC.
- La détermination de la catégorie d'IMC.
- La validation d'une mesure correcte.
- Le refus d'un poids inférieur à la limite autorisée.
- Le refus d'une taille inférieure à la limite autorisée.
- Le refus d'une date située dans le futur.

**Résultat obtenu : 6 tests réussis sur 6.**

Pour lancer les tests :

```bash
php tests/run_tests.php
```