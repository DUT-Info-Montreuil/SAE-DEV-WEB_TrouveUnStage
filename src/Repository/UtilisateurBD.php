<?php
require_once __DIR__ . '/../Commun/BDD.php';
require_once __DIR__ . '/../Model/Utilisateur.php';

class UtilisateurBD extends BDD {

    // Chercher un utilisateur avec son adresse e-mail
    public function chercherParEmail(string $email): ?Utilisateur {

        $requete = self::$pdo->prepare(
            "SELECT ID, MDP, Nom, `Prénom`, Email, Est_Entreprise, ID_2
             FROM Utilisateur WHERE Email = ?"
        );

        $requete->execute([$email]);
        $ligne = $requete->fetch();

        if ($ligne === false) {
            return null;
        }

        return Utilisateur::fromLigne($ligne);
    }

    // Vérifier si l'adresse e-mail existe déjà
    public function emailExiste(string $email): bool {

        $requete = self::$pdo->prepare(
            "SELECT ID FROM Utilisateur WHERE Email = ?"
        );

        $requete->execute([$email]);

        return $requete->fetch() !== false;
    }

    // Vérifier si le SIREN existe déjà
    public function sirenExiste(string $siren): bool {

        $requete = self::$pdo->prepare(
            "SELECT ID FROM Entreprise WHERE SIREN = ?"
        );

        $requete->execute([$siren]);

        return $requete->fetch() !== false;
    }

    // Ajouter un étudiant
    public function ajouterEtudiant(
        string $motDePasse,
        string $nom,
        string $prenom,
        string $email,
        string $date
    ): void {

        $requete = self::$pdo->prepare(
            "INSERT INTO Utilisateur
            (MDP, StatutCompte, ADMIN, Nom, `Prénom`, Email, Date_Inscription, Est_Entreprise)
            VALUES (?, 'Actif', FALSE, ?, ?, ?, ?, FALSE)"
        );

        $requete->execute([
            $motDePasse,
            $nom,
            $prenom,
            $email,
            $date
        ]);
    }

    // Ajouter une entreprise et son compte utilisateur
    public function ajouterEntreprise(array $donnees): void {

        self::$pdo->beginTransaction();

        try {

            // Ajouter l'entreprise
            $requete = self::$pdo->prepare(
                "INSERT INTO Entreprise
                (Nom, SIREN, Siège, Code_Postal, Code_NAF, Email,
                 Lien_Page_Carrière, Téléphone, Site, Affichable, Est_Active, Code)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, TRUE, TRUE, ?)"
            );

            $requete->execute([
                $donnees['entreprise'],
                $donnees['siren'],
                $donnees['siege'],
                $donnees['code_postal'],
                $donnees['code_naf'],
                $donnees['email'],
                $donnees['carriere'],
                $donnees['telephone'],
                $donnees['site'],
                $donnees['code_naf']
            ]);

            // Récupérer l'identifiant de l'entreprise
            $idEntreprise = self::$pdo->lastInsertId();

            // Ajouter le compte utilisateur lié à cette entreprise
            $requete = self::$pdo->prepare(
                "INSERT INTO Utilisateur
                (MDP, StatutCompte, ADMIN, Nom, `Prénom`, Email,
                 Date_Inscription, Est_Entreprise, ID_2)
                VALUES (?, 'Actif', FALSE, ?, ?, ?, ?, TRUE, ?)"
            );

            $requete->execute([
                $donnees['mot_de_passe'],
                $donnees['nom'],
                $donnees['prenom'],
                $donnees['email'],
                $donnees['date'],
                $idEntreprise
            ]);

            self::$pdo->commit();

        } catch (PDOException $e) {

            self::$pdo->rollBack();
            throw $e;
        }
    }

    // Récupérer les codes NAF pour le formulaire entreprise
    public function getCodesNAF(): array {

        $requete = self::$pdo->query(
            "SELECT Code, `Libellé` FROM Code_NAF ORDER BY Code"
        );

        return $requete->fetchAll();
    }
}
