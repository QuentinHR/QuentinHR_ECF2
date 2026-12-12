<?php

session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: utilisateurs/connexion.php');
    exit;
}

// Charger les fichiers nécessaires
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/services/csrf.php';

// Récupérer les informations actuelles
$sql = "SELECT email, pseudonyme, date_de_naissance, taille_reference
        FROM utilisateurs
        WHERE id_utilisateur = ?";

$requete = $pdo->prepare($sql);
$requete->execute([$_SESSION['id_utilisateur']]);

$utilisateur = $requete->fetch();

if (!$utilisateur) {
    die("Utilisateur introuvable.");
}

// Récupérer une éventuelle erreur de pseudonyme
$erreur_pseudonyme = $_SESSION['erreur_pseudonyme'] ?? '';
unset($_SESSION['erreur_pseudonyme']);

// Conserver le pseudonyme saisi en cas d'erreur
$pseudonyme_saisi = $_SESSION['pseudonyme_saisi'] ?? $utilisateur['pseudonyme'];
unset($_SESSION['pseudonyme_saisi']);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Modifier mon profil</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h1>Modifier mon profil</h1>

    <form method="POST" action="enregistrer_profil.php">

        <input
            type="hidden"
            name="token_csrf"
            value="<?= htmlspecialchars(genererTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>"
        >

        <label for="pseudonyme">Pseudonyme :</label>

        <input
            type="text"
            id="pseudonyme"
            name="pseudonyme"
            value="<?= htmlspecialchars($pseudonyme_saisi, ENT_QUOTES, 'UTF-8') ?>"
            maxlength="50"
            required
        >

        <br><br>

        <label for="email">Adresse e-mail :</label>

        <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($utilisateur['email'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <br><br>

        <label for="date_de_naissance">Date de naissance :</label>

        <input
            type="date"
            id="date_de_naissance"
            name="date_de_naissance"
            value="<?= htmlspecialchars($utilisateur['date_de_naissance'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >

        <br><br>

        <label for="taille_reference">
            Taille de référence (en mètres) :
        </label>

        <input
            type="number"
            id="taille_reference"
            name="taille_reference"
            step="0.01"
            min="0.50"
            max="2.50"
            value="<?= htmlspecialchars($utilisateur['taille_reference'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >

        <br><br>

        <button type="submit">
            Enregistrer les modifications
        </button>

    </form>

    <p>
        <a href="profil.php">Retour à mon profil</a>
    </p>

    <script>
        const erreurPseudonyme = <?= json_encode(
            $erreur_pseudonyme,
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
        ) ?>;

        if (erreurPseudonyme) {

            const champ = document.getElementById('pseudonyme');

            champ.setCustomValidity(erreurPseudonyme);

            champ.focus();
            champ.reportValidity();

            champ.addEventListener('input', function () {
                champ.setCustomValidity('');
            });
        }
    </script>

</body>
</html>