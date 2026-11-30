<?php
// Point d'entrée : charge les classes, crée les objets et route l'action demandée.
require_once __DIR__ . '/../src/Commun/fonctions.php';
require_once __DIR__ . '/../src/Repository/UtilisateurBD.php';
require_once __DIR__ . '/../src/Controller/UtilisateurController.php';

$controller = new UtilisateurController(new UtilisateurBD());
$action = $_GET['action'] ?? 'accueil';

switch ($action) {
    case 'accueil':
        $controller->accueil();
        break;
    case 'choixInscription':
        $controller->choixInscription();
        break;
    case 'inscriptionEtudiant':
        $controller->formulaireEtudiant();
        break;
    case 'inscriptionEntreprise':
        $controller->formulaireEntreprise();
        break;
    case 'traiterInscription':
        $controller->traiterInscription();
        break;
    case 'connexion':
        $controller->connexion();
        break;
    case 'tableauDeBord':
        $controller->tableauDeBord();
        break;
    case 'deconnexion':
        $controller->deconnexion();
        break;
    default:
        http_response_code(404);
        echo 'Page introuvable.';
}
