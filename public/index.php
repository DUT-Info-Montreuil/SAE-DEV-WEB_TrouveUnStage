<?php
// Point d'entrée : charge les classes, crée les objets et route l'action demandée.
require_once __DIR__ . '/../src/Commun/fonctions.php';
require_once __DIR__ . '/../src/Repository/UtilisateurBD.php';
require_once __DIR__ . '/../src/Controller/UtilisateurController.php';
require_once __DIR__ . '/../src/Repository/EntrepriseBD.php';
require_once __DIR__ . '/../src/Controller/EntrepriseController.php';
require_once __DIR__ . '/../src/Repository/FiltreBD.php';
require_once __DIR__ . '/../src/Controller/FiltreController.php';
require_once __DIR__ . '/../src/Repository/ProfilBD.php';
require_once __DIR__ . '/../src/Controller/ProfilController.php';
require_once __DIR__ . '/../src/Repository/OffreBD.php';
require_once __DIR__ . '/../src/Controller/OffreController.php';

$controller = new UtilisateurController(new UtilisateurBD());
$filtreBD = new FiltreBD();
$entrepriseController = new EntrepriseController(new EntrepriseBD(), $filtreBD);
$filtreController = new FiltreController($filtreBD);
$profilController = new ProfilController(new ProfilBD());
$action = $_GET['action'] ?? 'accueil';
$offreController = new OffreController(new OffreBD());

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
    case 'administration':
        $controller->administration();
        break;
    case 'modifierCompteAdmin':
        $controller->modifierCompteAdmin();
        break;
    case 'enregistrerModificationCompteAdmin':
        $controller->enregistrerModificationCompteAdmin();
        break;
    case 'supprimerCompteAdmin':
        $controller->supprimerCompteAdmin();
        break;
    case 'deconnexion':
        $controller->deconnexion();
        break;
    case 'entreprises':
        $entrepriseController->liste();
        break;
    case 'profil':
        $profilController->afficher();
        break;
    case 'modifierProfil':
        $profilController->modifier();
        break;
    case 'supprimerCompte':
        $profilController->supprimer();
        break;
    case 'filtres':
        $filtreController->liste();
        break;
    case 'enregistrerFiltre':
        $filtreController->enregistrer();
        break;
    case 'modifierFiltre':
        $filtreController->modifier();
        break;
    case 'supprimerFiltre':
        $filtreController->supprimer();
        break;
    case 'appliquerFiltre':
        $filtreController->appliquer();
        break;

    case 'offres':
        $offreController->liste();
        break;
    default:
        http_response_code(404);
        echo 'Page introuvable.';

}
