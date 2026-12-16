<?php
require_once __DIR__ . '/../Commun/BDD.php';

// Accès à la base pour la page « Mon profil ».
class ProfilBD extends BDD {

    // Récupérer le hash du mot de passe d'un utilisateur
    public function trouverMotDePasse(int $id): ?string {

        $requete = self::$pdo->prepare(
            "SELECT MDP FROM Utilisateur WHERE ID = ?"
        );

        $requete->execute([$id]);
        $ligne = $requete->fetch();

        return $ligne === false ? null : $ligne['MDP'];
    }

    // Vérifier si l'adresse e-mail existe déjà
    public function emailExiste(string $email): bool {

        $requete = self::$pdo->prepare(
            "SELECT ID FROM Utilisateur WHERE Email = ?"
        );

        $requete->execute([$email]);

        return $requete->fetch() !== false;
    }

    // Changer l'adresse e-mail de connexion
    public function changerEmail(int $id, string $email): void {

        $requete = self::$pdo->prepare(
            "UPDATE Utilisateur SET Email = ? WHERE ID = ?"
        );

        $requete->execute([$email, $id]);
    }

    // Changer le mot de passe (le hash est calculé par le contrôleur)
    public function changerMotDePasse(int $id, string $hash): void {

        $requete = self::$pdo->prepare(
            "UPDATE Utilisateur SET MDP = ? WHERE ID = ?"
        );

        $requete->execute([$hash, $id]);
    }

    // Supprimer le compte (les filtres partent avec lui, l'entreprise reste dans l'annuaire)
    public function supprimerCompte(int $id): void {

        $requete = self::$pdo->prepare(
            "DELETE FROM Utilisateur WHERE ID = ?"
        );

        $requete->execute([$id]);
    }
}
