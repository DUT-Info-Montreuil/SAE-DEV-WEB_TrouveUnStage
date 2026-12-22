<?php
class UtilisateurController {

    private UtilisateurBD $bd;

    public function __construct(UtilisateurBD $bd) {
        $this->bd = $bd;
    }

    private function rediriger(string $action): void {
        header('Location: index.php' . ($action !== '' ? '?action=' . $action : ''));
        exit;
    }

    private function refuser(string $message, string $action): void {
        $_SESSION['erreur'] = $message;
        $this->rediriger($action);
    }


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
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

        if ($type === 'etudiant') {
            $this->bd->ajouterEtudiant($hash, $nom, $prenom, $email, $date);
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
                    'mot_de_passe' => $hash,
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


    public function connexion(): void {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            $utilisateur = $this->bd->chercherParEmail($email);



            if ($utilisateur !== null && password_verify($motDePasse, $utilisateur->getMotDePasse())) {
                $_SESSION['utilisateur'] = $utilisateur->versSession();

                if (!empty($_SESSION['utilisateur']['ADMIN'])) {
                    $this->rediriger('tableauDeBord');
                }

                $this->rediriger('tableauDeBord');
            }



            $this->refuser('Adresse e-mail ou mot de passe incorrect.', 'connexion');
        }

        $erreur = $_SESSION['erreur'] ?? '';
        unset($_SESSION['erreur']);
        require __DIR__ . '/../View/connexion.php';
    }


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

    public function administration(): void {
        exigerConnexion();

        if (empty($_SESSION['utilisateur']['ADMIN'])) {
            $this->rediriger('tableauDeBord');
        }

        $utilisateurs = $this->bd->getTousLesUtilisateurs();

        require __DIR__ . '/../View/administration.php';
    }

    public function modifierCompteAdmin(): void {
        exigerConnexion();

        if (empty($_SESSION['utilisateur']['ADMIN'])) {
            $this->rediriger('tableauDeBord');
        }

        $id = (int)($_GET['id'] ?? 0);
        $compte = $this->bd->chercherParId($id);

        if ($compte === null) {
            $this->rediriger('administration');
        }

        $erreur = $_SESSION['erreur'] ?? '';
        unset($_SESSION['erreur']);

        require __DIR__ . '/../View/modifier_compte.php';
    }

    public function enregistrerModificationCompteAdmin(): void {
        exigerConnexion();

        if (empty($_SESSION['utilisateur']['ADMIN'])) {
            $this->rediriger('tableauDeBord');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('administration');
        }

        $id = (int)($_POST['id'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erreur'] = 'Vérifie les informations du compte.';
            header('Location: index.php?action=modifierCompteAdmin&id=' . $id);
            exit;
        }

        if ($this->bd->emailExistePourAutreCompte($email, $id)) {
            $_SESSION['erreur'] = 'Cette adresse e-mail est déjà utilisée.';
            header('Location: index.php?action=modifierCompteAdmin&id=' . $id);
            exit;
        }

        $this->bd->modifierUtilisateur($id, $nom, $prenom, $email);

        $this->rediriger('administration');
    }

    public function supprimerCompteAdmin(): void {
        exigerConnexion();

        if (empty($_SESSION['utilisateur']['ADMIN'])) {
            $this->rediriger('tableauDeBord');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('administration');
        }

        $id = (int)($_POST['id'] ?? 0);

        // Empêche l'administrateur de supprimer son propre compte.
        if ($id === (int)$_SESSION['utilisateur']['ID']) {
            $this->rediriger('administration');
        }

        $this->bd->supprimerUtilisateur($id);

        $this->rediriger('administration');
    }


}