<?php

session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: utilisateurs/connexion.php');
    exit;
}

// Vérifier que le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: modifier_profil.php');
    exit;
}

// Charger les fichiers nécessaires
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/services/csrf.php';

// Vérifier le jeton CSRF
$token_csrf = $_POST['token_csrf'] ?? null;

if (!verifierTokenCSRF($token_csrf)) {
    die("La vérification de sécurité a échoué. Recharge le formulaire et réessaie.");
}

// Récupérer les données du formulaire
$pseudonyme = trim($_POST['pseudonyme'] ?? '');
$email = trim($_POST['email'] ?? '');
$date_naissance = $_POST['date_de_naissance'] ?? '';
$taille = $_POST['taille_reference'] ?? '';

// Vérifier les champs obligatoires
if ($pseudonyme === '' || $email === '') {
    die("Le pseudonyme et l'adresse e-mail sont obligatoires.");
}

// Vérifier les longueurs
if (mb_strlen($pseudonyme) > 50 || mb_strlen($email) > 254) {
    die("Le pseudonyme ou l'adresse e-mail est trop long.");
}

// Vérifier le format de l'e-mail
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("L'adresse e-mail n'est pas valide.");
}

// Vérifier la date de naissance
if ($date_naissance !== '') {

    $date = DateTime::createFromFormat('!Y-m-d', $date_naissance);

    if (
        !$date ||
        $date->format('Y-m-d') !== $date_naissance ||
        $date > new DateTime('today')
    ) {
        die("La date de naissance est invalide.");
    }

} else {
    $date_naissance = null;
}

// Vérifier la taille
if ($taille !== '') {

    if (
        !is_numeric($taille) ||
        (float) $taille < 0.50 ||
        (float) $taille > 2.50
    ) {
        die("La taille doit être comprise entre 0,50 m et 2,50 m.");
    }

    $taille = number_format((float) $taille, 2, '.', '');

} else {
    $taille = null;
}

// Vérifier que le pseudonyme n'est pas utilisé par un autre compte
$sql_verification = "SELECT COUNT(*)
                     FROM utilisateurs
                     WHERE pseudonyme = ?
                     AND id_utilisateur != ?";

$requete_verification = $pdo->prepare($sql_verification);

$requete_verification->execute([
    $pseudonyme,
    $_SESSION['id_utilisateur']
]);

$pseudonyme_existant = $requete_verification->fetchColumn();

// Refuser le pseudonyme s'il appartient à un autre compte
if ($pseudonyme_existant > 0) {

    $_SESSION['erreur_pseudonyme'] =
        "Ce pseudonyme est déjà utilisé par un autre utilisateur.";

    $_SESSION['pseudonyme_saisi'] = $pseudonyme;

    header('Location: modifier_profil.php');
    exit;
}

// Mettre à jour uniquement le compte connecté
try {

    $sql = "UPDATE utilisateurs
            SET pseudonyme = ?,
                email = ?,
                date_de_naissance = ?,
                taille_reference = ?
            WHERE id_utilisateur = ?";

    $requete = $pdo->prepare($sql);

    $requete->execute([
        $pseudonyme,
        $email,
        $date_naissance,
        $taille,
        $_SESSION['id_utilisateur']
    ]);

    header('Location: profil.php');
    exit;

} catch (PDOException $e) {

    if ($e->getCode() === '23000') {

        $_SESSION['erreur_profil'] =
            "Ce pseudonyme ou cette adresse e-mail est déjà utilisé.";

        header('Location: modifier_profil.php');
        exit;
    }

    error_log($e->getMessage());

    die("Une erreur est survenue lors de la modification du profil.");
}

?>