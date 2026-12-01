<?php
// Le contrôleur reçoit les actions, vérifie les formulaires,
// appelle le modèle (UtilisateurBD) puis affiche la bonne vue.
class UtilisateurController {

    private UtilisateurBD $bd;

    public function __construct(UtilisateurBD $bd) {
        $this->bd = $bd;
    }

    // Redirige vers une autre action du routeur.
    private function rediriger(string $action): void {
        header('Location: index.php' . ($action !== '' ? '?action=' . $action : ''));
        exit;
    }

    // Enregistre un message d'erreur en session et revient sur la page indiquée.
    private function refuser(string $message, string $action): void {
        $_SESSION['erreur'] = $message;
        $this->rediriger($action);
    }

    // ---------- Pages ----------

    public function accueil(): void {
        require __DIR__ . '/../View/accueil.php';
    }

    public function choixInscription(): void {
        require __DIR__ . '/../View/inscription.php';
    }

    public function formulaireEtudiant(): void {
        $erreur = $_SESSION['erreur'] ?? '';
        unset($_SESSION['erreur']);
        require __DIR__ . '/../View/inscription_etudiant.php';
    }

    public function formulaireEntreprise(): void {
        $erreur = $_SESSION['erreur'] ?? '';
        unset($_SESSION['erreur']);
        $codes = $this->bd->getCodesNAF();
        require __DIR__ . '/../View/inscription_entreprise.php';
    }

    // ---------- Inscription ----------

    public function traiterInscription(): void {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('choixInscription');
        }

        $type = $_POST['type_compte'] ?? '';
        if ($type !== 'etudiant' && $type !== 'entreprise') {
            $this->rediriger('choixInscription');
        }

        // Page à réafficher en cas d'erreur
        $page = ($type === 'entreprise') ? 'inscriptionEntreprise' : 'inscriptionEtudiant';

        $prenom = trim($_POST['prenom'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        if ($prenom === '' || $nom === '' || $motDePasse === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->refuser('Vérifie ton nom, ton prénom, ton e-mail et ton mot de passe.', $page);
        }

        if ($this->bd->emailExiste($email)) {
            $this->refuser('Cette adresse e-mail est déjà utilisée.', $page);
        }

        $date = date('Y-m-d');

        if ($type === 'etudiant') {
            $this->bd->ajouterEtudiant($motDePasse, $nom, $prenom, $email, $date);
        } else {
            $entreprise = trim($_POST['entreprise'] ?? '');
            $siren = preg_replace('/\D/', '', $_POST['siren'] ?? '');
            $siege = trim($_POST['siege'] ?? '');
            $codePostal = trim($_POST['code_postal'] ?? '');
            $codeNaf = trim($_POST['code_naf'] ?? '');

            if ($entreprise === '' || strlen($siren) !== 9 || $siege === '' || $codePostal === '' || $codeNaf === '') {
                $this->refuser('Vérifie les informations de ton entreprise et le SIREN.', $page);
            }

            try {
                $this->bd->ajouterEntreprise([
                    'entreprise'   => $entreprise,
                    'siren'        => $siren,
                    'siege'        => $siege,
                    'code_postal'  => $codePostal,
                    'code_naf'     => $codeNaf,
                    'email'        => $email,
                    'carriere'     => trim($_POST['carriere'] ?? '') ?: null,
                    'telephone'    => trim($_POST['telephone'] ?? '') ?: null,
                    'site'         => trim($_POST['site'] ?? '') ?: null,
                    'mot_de_passe' => $motDePasse,
                    'nom'          => $nom,
                    'prenom'       => $prenom,
                    'date'         => $date
                ]);
            } catch (PDOException $e) {
                $this->refuser('Impossible de créer le compte (le SIREN est peut-être déjà utilisé).', $page);
            }
        }

        // Connecter automatiquement le nouvel utilisateur
        $utilisateur = $this->bd->chercherParEmail($email);
        $_SESSION['utilisateur'] = $utilisateur->versSession();
        $this->rediriger('tableauDeBord');
    }

    // ---------- Connexion ----------

    public function connexion(): void {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            $utilisateur = $this->bd->chercherParEmail($email);

            // Sprint 1 : comparaison simple. Le hachage sera ajouté dans un prochain sprint.
            if ($utilisateur !== null && $motDePasse === $utilisateur->getMotDePasse()) {
                $_SESSION['utilisateur'] = $utilisateur->versSession();
                $this->rediriger('tableauDeBord');
            }

            $this->refuser('Adresse e-mail ou mot de passe incorrect.', 'connexion');
        }

        $erreur = $_SESSION['erreur'] ?? '';
        unset($_SESSION['erreur']);
        require __DIR__ . '/../View/connexion.php';
    }

    // ---------- Tableau de bord et déconnexion ----------

    public function tableauDeBord(): void {
        exigerConnexion();

        $utilisateur = $_SESSION['utilisateur'];
        $estEntreprise = (bool)$utilisateur['Est_Entreprise'];

        require __DIR__ . '/../View/tableau_de_bord.php';
    }

    public function deconnexion(): void {
        session_destroy();
        $this->rediriger('');
    }
}