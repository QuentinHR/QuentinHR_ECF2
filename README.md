# Mon Coach Santé

## 1. Présentation du projet

**Mon Coach Santé** est une application web mobile permettant aux utilisateurs de suivre leur santé et leur évolution physique grâce à un historique de mesures personnelles.

L'application est développée en PHP natif avec une base de données MariaDB.

## 2. Fonctionnalités développées

### Gestion des utilisateurs
- Inscription avec adresse e-mail et pseudonyme.
- Connexion et déconnexion sécurisées.
- Hachage des mots de passe.
- Connexion automatique après inscription.
- Consultation et modification du profil.
- Suppression du compte utilisateur après vérification du mot de passe.

### Gestion des mesures de santé
- Ajout d'une mesure comprenant une date, un poids, une taille et un commentaire facultatif.
- Consultation de l'historique des mesures.
- Modification d'une mesure existante.
- Suppression d'une mesure.
- Remplacement automatique d'une mesure lorsqu'une nouvelle mesure est enregistrée à la même date.
- Calcul automatique de l'IMC côté serveur.
- Affichage de la catégorie correspondant à l'IMC.

### Calcul de l'IMC

L'indice de masse corporelle est calculé côté serveur selon la formule suivante :

IMC = Poids (kg) / Taille² (m)

L'IMC est arrondi à une décimale.

Les catégories utilisées sont :
- Inférieur à 18,5 : insuffisance pondérale.
- De 18,5 à moins de 25 : corpulence normale.
- De 25 à moins de 30 : surpoids.
- Supérieur ou égal à 30 : obésité.

## 3. Technologies utilisées

- **PHP natif** : développement back-end.
- **MariaDB** : gestion de la base de données.
- **PDO** : communication avec la base de données.
- **HTML5** : structure des pages.
- **CSS3** : mise en forme et adaptation aux appareils mobiles.
- **JavaScript** : interactions côté client et requêtes Fetch API.
- **JSON** : format d'échange des données de l'API REST.
- **Git et GitHub** : gestion du versionnement du projet.
- **XAMPP** : environnement de développement local.
- **DBeaver** : administration et gestion de la base de données.

## 4. Sécurité

Plusieurs mesures de sécurité ont été mises en place :

- Hachage des mots de passe avec `password_hash()`.
- Vérification des mots de passe avec `password_verify()`.
- Utilisation de requêtes SQL préparées avec PDO pour limiter les risques d'injection SQL.
- Protection des formulaires contre les attaques CSRF grâce à des jetons générés avec `random_bytes()` et vérifiés avec `hash_equals()`.
- Gestion des sessions utilisateurs.
- Régénération de l'identifiant de session après authentification.
- Vérification de l'authentification avant l'accès aux pages privées.
- Vérification de la propriété des mesures avant leur modification ou leur suppression.
- Échappement des données affichées en HTML avec `htmlspecialchars()` pour limiter les risques de failles XSS.
- Validation des données côté serveur.
- Calcul de l'IMC exclusivement côté serveur.
- Gestion des erreurs sans exposer les informations sensibles de la base de données.

Les données personnelles de chaque utilisateur sont isolées grâce aux contrôles d'accès effectués côté serveur.

## 5. Prérequis

Pour installer et exécuter le projet, les éléments suivants sont nécessaires :

- Windows 11 ou environnement compatible.
- XAMPP avec Apache et PHP.
- MariaDB.
- DBeaver ou un autre outil de gestion de base de données.
- Un navigateur web récent.
- Git (facultatif, pour récupérer le projet).

## 6. Installation du projet

### Étape 1 : Récupération du projet

Cloner le dépôt GitHub :

```bash
git clone https://github.com/QuentinHR/QuentinHR_ECF2.git
```

Placer ensuite le dossier du projet dans le répertoire `htdocs` de XAMPP.

Le chemin attendu est :

```text
C:\xampp\htdocs\mon_coach_sante
```

### Étape 2 : Démarrage des services

Démarrer Apache depuis le panneau de contrôle XAMPP.

Démarrer MariaDB séparément si nécessaire.

Attention : si MariaDB utilise déjà le port 3306, ne pas démarrer simultanément le service MySQL de XAMPP sur ce même port.

### Étape 3 : Création de la base de données

Ouvrir DBeaver et se connecter au serveur MariaDB.

Importer le script SQL situé dans :

```text
database/mon_coach_sante.sql
```

Ce script crée la base de données `mon_coach_sante` ainsi que les six tables nécessaires au projet.

### Étape 4 : Configuration de la connexion

Dans le dossier `config`, copier le fichier :

```text
config/config.example.php
```

et créer une copie nommée :

```text
config/config.php
```

Modifier ensuite les paramètres de connexion selon l'environnement local :

- Hôte MariaDB.
- Port.
- Nom de la base de données.
- Nom d'utilisateur.
- Mot de passe.

Le fichier `config/config.php` contient les informations de connexion personnelles et n'est pas versionné sur GitHub.

### Étape 5 : Lancement de l'application

Ouvrir un navigateur et accéder à l'adresse :

```text
http://localhost/mon_coach_sante/utilisateurs/inscription.php
```

Créer un compte utilisateur pour accéder à l'application.

## 7. Organisation du projet

```text
mon_coach_sante/
│
├── api/
│   └── mesures.php
│
├── config/
│   ├── config.php
│   └── config.example.php
│
├── css/
│   └── style.css
│
├── database/
│   └── mon_coach_sante.sql
│
├── utilisateurs/
│   ├── inscription.php
│   ├── connexion.php
│   ├── deconnexion.php
│   └── supprimer_compte.php
│
├── services/
│   ├── calcul_imc.php
│   ├── validation_mesure.php
│   └── csrf.php
│
├── tests/
│   ├── run_tests.php
│   └── README.md
│
├── mesures/
│
├── objectifs/
│
├── invitations/
│
├── relations/
│
├── encouragements/
│
├── accueil.php
├── profil.php
├── modifier_profil.php
├── enregistrer_profil.php
├── mesures.php
├── enregistrer_mesure.php
├── modifier_mesure.php
├── enregistrer_modification_mesure.php
├── supprimer_mesure.php
├── .gitignore
└── README.md
```

Les dossiers `objectifs`, `invitations`, `relations` et `encouragements` sont prévus dans l'architecture générale de l'application.

## 8. API REST

### Récupération de l'historique des mesures

**Route :**

```http
GET /mon_coach_sante/api/mesures.php
```

**Description :**

Permet de récupérer l'ensemble des mesures de l'utilisateur actuellement connecté.

**Authentification :**

Une session utilisateur active est obligatoire.

**Réponse en cas de succès :**

Code HTTP : `200 OK`

Les données sont retournées au format JSON.

La réponse contient les propriétés suivantes :

- `succes` : indique si la requête a réussi.
- `nombre` : nombre de mesures retournées.
- `mesures` : tableau des mesures de l'utilisateur.

Chaque mesure contient :

- `id_mesure` : identifiant de la mesure.
- `date` : date de la mesure.
- `poids` : poids en kilogrammes.
- `taille` : taille en mètres.
- `imc` : IMC calculé côté serveur et arrondi à une décimale.
- `categorie` : catégorie correspondant à l'IMC.
- `commentaire` : commentaire facultatif.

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

## 9. Tests automatisés

Le projet dispose de tests automatisés portant sur les règles métier.

Les tests vérifient notamment :

1. Le calcul correct de l'IMC.
2. La détermination de la catégorie d'IMC.
3. La validation d'une mesure correcte.
4. Le refus d'un poids inférieur à la limite autorisée.
5. Le refus d'une taille inférieure à la limite autorisée.
6. Le refus d'une date située dans le futur.

**Résultat obtenu : 6 tests réussis sur 6.**

### Exécution des tests

Depuis le répertoire racine du projet, ouvrir un terminal et exécuter :

```bash
php tests/run_tests.php
```

Les résultats des tests sont affichés directement dans le terminal.

## 10. Versionnement

Le projet est versionné avec Git et hébergé sur GitHub.

Dépôt :

https://github.com/QuentinHR/QuentinHR_ECF2.git

Le fichier `.gitignore` permet notamment d'exclure les fichiers de configuration sensibles et les fichiers temporaires.

Le fichier `config/config.php` ne doit jamais être publié sur le dépôt.