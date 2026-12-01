<?php
// Les fonctions communes sont chargées par le routeur.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($valeur): string {
    return htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8');
}

function exigerConnexion(): void {
    if (empty($_SESSION['utilisateur'])) {
        header('Location: index.php?action=connexion');
        exit;
    }

/**
 * Échappe une valeur avant affichage HTML (protection XSS).
 */
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Construit une URL interne vers une page du site (routage par ?page=).
 */
function url(string $page, array $params = []): string
{
    return 'index.php?' . http_build_query(array_merge(['page' => $page], $params));
}

/**
 * Indique si une valeur texte est renseignée (non nulle, non vide).
 */
function estRenseigne(?string $valeur): bool
{
    return $valeur !== null && trim($valeur) !== '';
}

/**
 * Retourne l'URL si elle est un lien http(s) valide, sinon une chaîne vide
 * (évite les liens dangereux de type javascript:).
 */
function lienSur(?string $valeur): string
{
    return $valeur !== null && preg_match('#^https?://#i', trim($valeur)) ? trim($valeur) : '';
}

/**
 * Affiche un lien externe "Ouvrir" ou un tiret si le lien est absent.
 */
function lienExterne(?string $valeur): string
{
    $lien = lienSur($valeur);
    return $lien === ''
        ? '—'
        : '<a href="' . e($lien) . '" target="_blank" rel="noopener noreferrer">Ouvrir</a>';
}

/**
 * Affiche la vue demandée en lui passant des variables.
 */
function afficherVue(string $vue, array $donnees = []): void
{
    extract($donnees, EXTR_SKIP);
    require __DIR__ . '/../View/' . $vue . '.php';
}
