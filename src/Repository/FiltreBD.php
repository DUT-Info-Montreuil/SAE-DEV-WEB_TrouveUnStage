<?php
require_once __DIR__ . '/../Commun/BDD.php';
require_once __DIR__ . '/../Model/Filtre.php';

// Accès à la base pour les filtres enregistrés (table Filtre_Entreprise).
class FiltreBD extends BDD {

    // Colonnes lues, renommées pour Filtre::depuisLigne
    private const COLONNES = "ID AS id, Nom_Filtre AS nom, Pres_Tel AS tel, Pres_Email AS email,
        `Pres_Page_Carrière` AS carriere, Pres_Site AS site, Pres_Gmaps AS gmaps, Departement AS departement";

    // Liste des filtres d'un utilisateur, par ordre alphabétique
    public function listerParUtilisateur(int $idUtilisateur): array {

        $requete = self::$pdo->prepare(
            "SELECT " . self::COLONNES . " FROM Filtre_Entreprise
             WHERE ID_Utilisateur = ? ORDER BY Nom_Filtre"
        );

        $requete->execute([$idUtilisateur]);

        return array_map([Filtre::class, 'depuisLigne'], $requete->fetchAll());
    }

    // Chercher un filtre, uniquement s'il appartient à l'utilisateur
    public function trouver(int $id, int $idUtilisateur): ?Filtre {

        $requete = self::$pdo->prepare(
            "SELECT " . self::COLONNES . " FROM Filtre_Entreprise
             WHERE ID = ? AND ID_Utilisateur = ?"
        );

        $requete->execute([$id, $idUtilisateur]);
        $ligne = $requete->fetch();

        return $ligne === false ? null : Filtre::depuisLigne($ligne);
    }

    // Nombre de filtres d'un utilisateur
    public function compter(int $idUtilisateur): int {

        $requete = self::$pdo->prepare(
            "SELECT COUNT(*) FROM Filtre_Entreprise WHERE ID_Utilisateur = ?"
        );

        $requete->execute([$idUtilisateur]);

        return (int)$requete->fetchColumn();
    }

    // Vérifier si l'utilisateur a déjà un filtre avec ce nom (en ignorant le filtre $sauf)
    public function nomExiste(int $idUtilisateur, string $nom, int $sauf = 0): bool {

        $requete = self::$pdo->prepare(
            "SELECT ID FROM Filtre_Entreprise
             WHERE ID_Utilisateur = ? AND Nom_Filtre = ? AND ID <> ?"
        );

        $requete->execute([$idUtilisateur, $nom, $sauf]);

        return $requete->fetch() !== false;
    }

    // Ajouter un filtre
    public function ajouter(int $idUtilisateur, string $nom, array $filtres): void {

        $requete = self::$pdo->prepare(
            "INSERT INTO Filtre_Entreprise
            (Nom_Filtre, Pres_Tel, Pres_Email, `Pres_Page_Carrière`, Pres_Site, Pres_Gmaps, Departement, ID_Utilisateur)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $requete->execute([
            $nom,
            (int)$filtres['tel'],
            (int)$filtres['email'],
            (int)$filtres['carriere'],
            (int)$filtres['site'],
            (int)$filtres['gmaps'],
            $filtres['departement'] !== '' ? $filtres['departement'] : null,
            $idUtilisateur
        ]);
    }

    // Modifier un filtre de l'utilisateur
    public function modifier(int $id, int $idUtilisateur, string $nom, array $filtres): void {

        $requete = self::$pdo->prepare(
            "UPDATE Filtre_Entreprise
             SET Nom_Filtre = ?, Pres_Tel = ?, Pres_Email = ?, `Pres_Page_Carrière` = ?,
                 Pres_Site = ?, Pres_Gmaps = ?, Departement = ?
             WHERE ID = ? AND ID_Utilisateur = ?"
        );

        $requete->execute([
            $nom,
            (int)$filtres['tel'],
            (int)$filtres['email'],
            (int)$filtres['carriere'],
            (int)$filtres['site'],
            (int)$filtres['gmaps'],
            $filtres['departement'] !== '' ? $filtres['departement'] : null,
            $id,
            $idUtilisateur
        ]);
    }

    // Supprimer un filtre de l'utilisateur
    public function supprimer(int $id, int $idUtilisateur): void {

        $requete = self::$pdo->prepare(
            "DELETE FROM Filtre_Entreprise WHERE ID = ? AND ID_Utilisateur = ?"
        );

        $requete->execute([$id, $idUtilisateur]);
    }
}
