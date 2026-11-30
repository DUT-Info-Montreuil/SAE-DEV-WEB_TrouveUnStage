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
}
