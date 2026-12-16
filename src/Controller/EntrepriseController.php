<?php
class EntrepriseController {

    private EntrepriseBD $bd;
    private FiltreBD $filtres;

    public function __construct(EntrepriseBD $bd, FiltreBD $filtres) {
        $this->bd = $bd;
        $this->filtres = $filtres;
    }

    public function liste(): void {
        exigerConnexion();

        $nomsDepartements = require __DIR__ . '/../Commun/departements.php';

        $filtres = self::lireFiltres($_GET);
        $entreprises = $this->bd->rechercher($filtres);
        $nombre = $this->bd->compter($filtres);
        $departements = $this->bd->listerDepartements($nomsDepartements);

        // Filtres enregistrés : réservés aux étudiants
        $peutFiltrer = !$_SESSION['utilisateur']['Est_Entreprise'];
        $mesFiltres = $peutFiltrer ? $this->filtres->listerParUtilisateur((int)$_SESSION['utilisateur']['ID']) : [];

        // Messages laissés par FiltreController (enregistrement d'un filtre)
        $erreur = $_SESSION['erreur'] ?? '';
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['erreur'], $_SESSION['message']);

        require __DIR__ . '/../View/liste_entreprises.php';
    }

    // Nettoie et normalise les filtres reçus (URL ou formulaire). Publique : FiltreController l'utilise aussi.
    public static function lireFiltres(array $entree): array {
        $filtres = [];

        foreach (['tel', 'email', 'carriere', 'site', 'gmaps'] as $cle) {
            $filtres[$cle] = isset($entree[$cle]) && $entree[$cle] === '1';
        }

        $departement = $entree['departement'] ?? '';
        $departement = is_string($departement) ? trim($departement) : '';
        $filtres['departement'] = preg_match('/^(\d{2}|2[AB]|\d{3})$/', $departement) ? $departement : '';

        return $filtres;
    }
}
