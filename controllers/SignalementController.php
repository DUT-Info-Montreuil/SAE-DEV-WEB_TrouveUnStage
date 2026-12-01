<?php
require_once 'models/Signalement.php';

class SignalementController {

    private function verifierConnexion() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['utilisateur'])) {
            header('Location: index.php?action=connexion');
            exit;
        }
    }

    public function formulaire($db) {
        $this->verifierConnexion();

        $idSignale = (int)($_GET['utilisateur'] ?? 0);
        $cible = Signalement::trouverUtilisateur($db, $idSignale);

        if (!$cible || $idSignale === (int)$_SESSION['utilisateur']['ID']) {
            echo 'Signalement impossible.';
            return;
        }

        $erreur = '';
        require 'views/signalements/formulaire.php';
    }

    public function enregistrer($db) {
        $this->verifierConnexion();

        $idSignale = (int)($_POST['utilisateur'] ?? 0);
        $motif = trim($_POST['motif'] ?? '');
        $idSignalant = (int)$_SESSION['utilisateur']['ID'];

        $cible = Signalement::trouverUtilisateur($db, $idSignale);
        if (!$cible || $idSignale === $idSignalant) {
            echo 'Signalement impossible.';
            return;
        }

        if ($motif === '') {
            $erreur = 'Choisis un motif.';
            require 'views/signalements/formulaire.php';
            return;
        }

        Signalement::ajouter($db, $idSignalant, $idSignale, $motif);

        echo 'Merci, ton signalement a bien été envoyé. <a href="index.php">Retour</a>';
    }
}