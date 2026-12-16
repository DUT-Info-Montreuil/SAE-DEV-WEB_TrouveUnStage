<?php
// Le contrôleur de la page « Mon profil » : changement de mot de passe, d'e-mail et suppression du compte.
class ProfilController {

    private ProfilBD $bd;

    public function __construct(ProfilBD $bd) {
        $this->bd = $bd;
    }

    // Redirige vers une autre action du routeur.
    private function rediriger(string $action): void {
        header('Location: index.php?action=' . $action);
        exit;
    }

    // Enregistre un message d'erreur en session et revient sur le profil.
    private function refuser(string $message): void {
        $_SESSION['erreur'] = $message;
        $this->rediriger('profil');
    }

    // Vérifie la requête (POST + jeton CSRF) puis le mot de passe actuel. Renvoie l'identifiant de l'utilisateur.
    private function verifierDemande(): int {
        exigerConnexion();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifierCsrf($_POST['jeton'] ?? '')) {
            http_response_code(403);
            echo 'Requête refusée.';
            exit;
        }

        $id = (int)$_SESSION['utilisateur']['ID'];
        $actuel = $_POST['mot_de_passe_actuel'] ?? '';
        $hash = $this->bd->trouverMotDePasse($id);

        if (!is_string($actuel) || $actuel === '' || $hash === null || !password_verify($actuel, $hash)) {
            $this->refuser('Le mot de passe actuel est incorrect.');
        }

        return $id;
    }

    // Lit un champ texte du formulaire (vide si absent ou invalide).
    private function lireTexte(string $cle): string {
        $valeur = $_POST[$cle] ?? '';
        return is_string($valeur) ? $valeur : '';
    }

    // ---------- Page ----------

    public function afficher(): void {
        exigerConnexion();

        $utilisateur = $_SESSION['utilisateur'];
        $erreur = $_SESSION['erreur'] ?? '';
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['erreur'], $_SESSION['message']);

        require __DIR__ . '/../View/profil.php';
    }

    // ---------- Modification ----------

    public function modifier(): void {
        $id = $this->verifierDemande();

        $nouveauMotDePasse = $this->lireTexte('nouveau_mot_de_passe');
        $nouvelEmail = trim($this->lireTexte('nouvel_email'));

        if ($nouveauMotDePasse === '' && $nouvelEmail === '') {
            $this->refuser('Renseigne un nouveau mot de passe ou une nouvelle adresse e-mail.');
        }

        // Mêmes conditions qu'à l'inscription
        if ($nouvelEmail !== '') {
            if (!filter_var($nouvelEmail, FILTER_VALIDATE_EMAIL)) {
                $this->refuser('Vérifie ta nouvelle adresse e-mail.');
            }
            if ($this->bd->emailExiste($nouvelEmail)) {
                $this->refuser('Cette adresse e-mail est déjà utilisée.');
            }
        }

        try {
            if ($nouvelEmail !== '') {
                $this->bd->changerEmail($id, $nouvelEmail);
                $_SESSION['utilisateur']['Email'] = $nouvelEmail;
            }
            if ($nouveauMotDePasse !== '') {
                $this->bd->changerMotDePasse($id, password_hash($nouveauMotDePasse, PASSWORD_DEFAULT));
            }
        } catch (PDOException $e) {
            $this->refuser('Impossible d\'enregistrer les modifications.');
        }

        $_SESSION['message'] = 'Modifications enregistrées.';
        $this->rediriger('profil');
    }

    // ---------- Suppression ----------

    public function supprimer(): void {
        $id = $this->verifierDemande();

        try {
            $this->bd->supprimerCompte($id);
        } catch (PDOException $e) {
            $this->refuser('Impossible de supprimer le compte pour le moment.');
        }

        session_destroy();
        $this->rediriger('connexion');
    }
}
