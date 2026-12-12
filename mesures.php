<?php

session_start();

// Charger le service CSRF
require_once __DIR__ . '/services/csrf.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: utilisateurs/connexion.php');
    exit;
}

// Connexion à la base de données
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/services/calcul_imc.php';

// Récupérer la taille de référence de l'utilisateur connecté
$sql_taille = "SELECT taille_reference
               FROM utilisateurs
               WHERE id_utilisateur = ?";

$requete_taille = $pdo->prepare($sql_taille);
$requete_taille->execute([$_SESSION['id_utilisateur']]);

$taille_reference = $requete_taille->fetchColumn();

// Récupérer toutes les mesures de l'utilisateur connecté
$sql = "SELECT
            id_mesure,
            date_de_mesure,
            poids,
            taille,
            commentaire
        FROM mesures
        WHERE id_utilisateur = ?
        ORDER BY date_de_mesure DESC";

$requete = $pdo->prepare($sql);
$requete->execute([$_SESSION['id_utilisateur']]);

$mesures = $requete->fetchAll();

// Récupérer les erreurs de validation éventuelles
$erreurs_mesure = $_SESSION['erreurs_mesure'] ?? [];

// Supprimer les erreurs de la session après récupération
unset($_SESSION['erreurs_mesure']);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes mesures - Mon Coach Santé</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>Mon suivi des mesures</h1>

    <?php if (isset($_SESSION['erreur_mesure'])): ?>

        <p style="color: red;">
            <?= htmlspecialchars($_SESSION['erreur_mesure'], ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php unset($_SESSION['erreur_mesure']); ?>

    <?php endif; ?>

    <h2>Ajouter une nouvelle mesure</h2>
 
<form method="POST" action="enregistrer_mesure.php">

    <input
        type="hidden"
        name="token_csrf"
        value="<?= htmlspecialchars(genererTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>"
    >

    <label for="date_de_mesure">Date de la mesure :</label>
    <input
        type="date"
        id="date_de_mesure"
        name="date_de_mesure"
        value="<?= date('Y-m-d') ?>"
        max="<?= date('Y-m-d') ?>"
        required
    >

    <br><br>

    <label for="poids">Poids (en kg) :</label>
    <input
        type="number"
        id="poids"
        name="poids"
        step="0.01"
        min="20"
        max="350"
        required
    >

    <br><br>

    <label for="taille">Taille (en mètres) :</label>
    <input
        type="number"
        id="taille"
        name="taille"
        step="0.01"
        min="0.50"
        max="2.50"
        value="<?= htmlspecialchars((string) $taille_reference, ENT_QUOTES, 'UTF-8') ?>"
        required
    >

    <br><br>

    <label for="commentaire">Commentaire (facultatif) :</label>
    <br>
    <textarea
        id="commentaire"
        name="commentaire"
        maxlength="500"
    ></textarea>

    <br><br>

    <button type="submit">Enregistrer ma mesure</button>

</form>

<h2>Historique de mes mesures</h2>

<?php if (count($mesures) === 0): ?>

    <p>Tu n'as pas encore enregistré de mesure.</p>

<?php else: ?>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Date</th>
                <th>Poids (kg)</th>
                <th>Taille (m)</th>
                <th>IMC</th>
                <th>Catégorie IMC</th>
                <th>Commentaire</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($mesures as $mesure): ?>

            <?php
                $resultat_imc = calculerIMC(
                    (float) $mesure['poids'],
                    (float) $mesure['taille']
                );

                $imc = $resultat_imc['imc'];
                $categorie_imc = $resultat_imc['categorie'];
            ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($mesure['date_de_mesure'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($mesure['poids'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($mesure['taille'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= number_format($imc, 1, ',', ' ') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($categorie_imc, ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($mesure['commentaire'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td>
                         <a href="modifier_mesure.php?id=<?= (int) $mesure['id_mesure'] ?>">
                        Modifier
                        </a>

                        <form method="POST" action="supprimer_mesure.php"
                            onsubmit="return confirm('Veux-tu vraiment supprimer cette mesure ?');">

                        <input
                            type="hidden"
                            name="token_csrf"
                            value="<?= htmlspecialchars(genererTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>"
                        >

                            <input
                            type="hidden"
                            name="id_mesure"
                            value="<?= (int) $mesure['id_mesure'] ?>"
                            >

                            <button type="submit">Supprimer</button>

                        </form>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>
    </table>

<?php endif; ?>

    <p>
        <a href="accueil.php">Retour à l'accueil</a>
    </p>

</body>
</html>