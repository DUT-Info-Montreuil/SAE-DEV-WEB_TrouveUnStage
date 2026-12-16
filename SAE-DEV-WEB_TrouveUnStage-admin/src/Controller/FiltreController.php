<?php
// Le contrôleur gère les filtres enregistrés : page « Mes filtres », enregistrement depuis la liste,
// modification, suppression et application d'un filtre. Réservé aux étudiants.
class FiltreController {

    private const MAX_FILTRES = 10;
    private const LONGUEUR_NOM = 50;

    private FiltreBD $bd;

    public function __construct(FiltreBD $bd) {
        $this->bd = $bd;
    }

    // Redirige vers une adresse du site.
    private function rediriger(string $adresse): void {
        header('Location: ' . $adresse);
        exit;
    }

    // Enregistre un message d'erreur en session et revient sur l'adresse indiquée.
    private function refuser(string $message, string $adresse): void {
        $_SESSION['erreur'] = $message;
        $this->rediriger($adresse);
    }

    // Arrête la page avec un code d'erreur.
    private function interdire(int $code, string $texte): void {
        http_response_code($code);
        echo $texte;
        exit;
    }

    private function exigerEtudiant(): void {
        exigerConnexion();

        if ($_SESSION['utilisateur']['Est_Entreprise']) {
            $this->interdire(403, 'Page réservée aux étudiants.');
        }
    }

    // Les actions qui modifient la base passent par un formulaire POST avec le jeton CSRF.
    private function exigerPost(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifierCsrf($_POST['jeton'] ?? '')) {
            $this->interdire(403, 'Requête refusée.');
        }
    }

    private function lireNom(): string {
        $nom = $_POST['nom_filtre'] ?? '';
        return is_string($nom) ? trim($nom) : '';
    }

    // Renvoie un message d'erreur si le nom n'est pas valable, sinon null.
    private function verifierNom(string $nom, int $idUtilisateur, int $sauf): ?string {
        if ($nom === '') {
            return 'Donne un nom à ton filtre.';
        }
        if (mb_strlen($nom) > self::LONGUEUR_NOM) {
            return 'Le nom du filtre est limité à ' . self::LONGUEUR_NOM . ' caractères.';
        }
        if ($this->bd->nomExiste($idUtilisateur, $nom, $sauf)) {
            return 'Tu as déjà un filtre avec ce nom.';
        }
        return null;
    }

    // ---------- Page « Mes filtres » ----------

    public function liste(): void {
        $this->exigerEtudiant();

        $nomsDepartements = require __DIR__ . '/../Commun/departements.php';
        $mesFiltres = $this->bd->listerParUtilisateur((int)$_SESSION['utilisateur']['ID']);

        $erreur = $_SESSION['erreur'] ?? '';
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['erreur'], $_SESSION['message']);

        require __DIR__ . '/../View/filtres.php';
    }

    // ---------- Enregistrement depuis la liste des entreprises ----------

    public function enregistrer(): void {
        $this->exigerEtudiant();
        $this->exigerPost();

        $idUtilisateur = (int)$_SESSION['utilisateur']['ID'];
        $filtres = EntrepriseController::lireFiltres($_POST);
        $nom = $this->lireNom();

        // Retour sur la liste, avec les mêmes filtres
        $retour = 'index.php?' . http_build_query(['action' => 'entreprises'] + array_filter($filtres));

        $erreur = $this->verifierNom($nom, $idUtilisateur, 0);
        if ($erreur === null && empty(array_filter($filtres))) {
            $erreur = 'Coche au moins un filtre avant de l\'enregistrer.';
        }
        if ($erreur === null && $this->bd->compter($idUtilisateur) >= self::MAX_FILTRES) {
            $erreur = 'Tu as atteint la limite de ' . self::MAX_FILTRES . ' filtres.';
        }
        if ($erreur !== null) {
            $this->refuser($erreur, $retour);
        }

        $this->bd->ajouter($idUtilisateur, $nom, $filtres);

        $_SESSION['message'] = 'Filtre « ' . $nom . ' » enregistré.';
        $this->rediriger($retour);
    }

    // ---------- Modification et suppression ----------

    public function modifier(): void {
        $this->exigerEtudiant();
        $this->exigerPost();

        $idUtilisateur = (int)$_SESSION['utilisateur']['ID'];
        $id = (int)($_POST['id'] ?? 0);

        if ($this->bd->trouver($id, $idUtilisateur) === null) {
            $this->interdire(404, 'Filtre introuvable.');
        }

        $filtres = EntrepriseController::lireFiltres($_POST);
        $nom = $this->lireNom();

        $erreur = $this->verifierNom($nom, $idUtilisateur, $id);
        if ($erreur === null && empty(array_filter($filtres))) {
            $erreur = 'Coche au moins un filtre avant de l\'enregistrer.';
        }
        if ($erreur !== null) {
            $this->refuser($erreur, 'index.php?action=filtres');
        }

        $this->bd->modifier($id, $idUtilisateur, $nom, $filtres);

        $_SESSION['message'] = 'Filtre « ' . $nom . ' » modifié.';
        $this->rediriger('index.php?action=filtres');
    }

    public function supprimer(): void {
        $this->exigerEtudiant();
        $this->exigerPost();

        $idUtilisateur = (int)$_SESSION['utilisateur']['ID'];
        $id = (int)($_POST['id'] ?? 0);

        if ($this->bd->trouver($id, $idUtilisateur) === null) {
            $this->interdire(404, 'Filtre introuvable.');
        }

        $this->bd->supprimer($id, $idUtilisateur);

        $_SESSION['message'] = 'Filtre supprimé.';
        $this->rediriger('index.php?action=filtres');
    }

    // ---------- Application d'un filtre ----------

    // Relance la recherche d'entreprises avec les critères du filtre.
    public function appliquer(): void {
        $this->exigerEtudiant();

        $filtre = $this->bd->trouver((int)($_GET['id'] ?? 0), (int)$_SESSION['utilisateur']['ID']);
        if ($filtre === null) {
            $this->interdire(404, 'Filtre introuvable.');
        }

        $this->rediriger('index.php?' . http_build_query(['action' => 'entreprises'] + $filtre->versParametres()));
    }
}
