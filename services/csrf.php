<?php

/**
 * Génère un jeton CSRF pour la session.
 *
 * @return string Le jeton de sécurité.
 */
function genererTokenCSRF(): string
{
    if (empty($_SESSION['token_csrf'])) {
        $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['token_csrf'];
}

/**
 * Vérifie le jeton CSRF envoyé par le formulaire.
 *
 * @param string|null $token Le jeton reçu.
 *
 * @return bool Vrai si le jeton est valide.
 */
function verifierTokenCSRF(?string $token): bool
{
    return isset($_SESSION['token_csrf'])
        && is_string($token)
        && hash_equals($_SESSION['token_csrf'], $token);
}

?>