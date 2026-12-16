<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($valeur): string {
    return htmlspecialchars((string)$valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function exigerConnexion(): void {
    if (empty($_SESSION['utilisateur'])) {
        header('Location: index.php?action=connexion');
        exit;
    }
}

function estRenseigne(?string $valeur): bool {
    return $valeur !== null && trim($valeur) !== '';
}

function lienSur(?string $valeur): string {
    return $valeur !== null && preg_match('#^https?://#i', trim($valeur)) ? trim($valeur) : '';
}

function lienExterne(?string $valeur): string {
    $lien = lienSur($valeur);
    return $lien === ''
        ? '—'
        : '<a href="' . e($lien) . '" target="_blank" rel="noopener noreferrer">Ouvrir</a>';
}

// Jeton CSRF : un jeton aléatoire par session, vérifié sur les formulaires qui modifient la base.
function jetonCsrf(): string {
    if (empty($_SESSION['jeton_csrf'])) {
        $_SESSION['jeton_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['jeton_csrf'];
}

function verifierCsrf($jeton): bool {
    return is_string($jeton) && !empty($_SESSION['jeton_csrf']) && hash_equals($_SESSION['jeton_csrf'], $jeton);
}
