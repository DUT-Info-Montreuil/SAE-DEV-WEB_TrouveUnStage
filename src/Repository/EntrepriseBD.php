<?php
require_once __DIR__ . '/../Commun/BDD.php';
require_once __DIR__ . '/../Model/Entreprise.php';

// Accès aux données des entreprises pour la recherche sauvage.
class EntrepriseBD extends BDD {

    // Filtres « présence d'une information » : nom du filtre => colonne de la table Entreprise.
    private const FILTRES_PRESENCE = [
        'tel'      => 'e.`Téléphone`',
        'email'    => 'e.Email',
        'carriere' => 'e.`Lien_Page_Carrière`',
        'site'     => 'e.Site',
        'gmaps'    => 'e.Lien_Gmaps',
    ];

    // Département déduit du code postal (2 chiffres, 3 pour l'outre-mer, 2A/2B pour la Corse).
    private const DEPARTEMENT_SQL = "CASE
        WHEN e.Code_Postal REGEXP '^(97|98)[0-9]{3}$' THEN LEFT(e.Code_Postal, 3)
        WHEN e.Code_Postal REGEXP '^20[0-9]{3}$' THEN IF(CAST(e.Code_Postal AS UNSIGNED) < 20200, '2A', '2B')
        WHEN e.Code_Postal REGEXP '^[0-9]{5}$' THEN LEFT(e.Code_Postal, 2)
        ELSE NULL
    END";

    // Retourne les entreprises correspondant aux filtres combinés.
    public function rechercher(array $filtres): array {
        [$where, $params] = $this->construireConditions($filtres);

        $sql = "SELECT e.ID AS id, e.Nom AS nom, e.SIREN AS siren, e.`Siège` AS siege,
                       e.Code_Postal AS code_postal, e.Code_NAF AS code_naf,
                       n.`Libellé` AS libelle_naf, e.Email AS email,
                       e.`Téléphone` AS telephone, e.Site AS site,
                       e.`Lien_Page_Carrière` AS lien_page_carriere,
                       e.Lien_Gmaps AS lien_gmaps,
                       " . self::DEPARTEMENT_SQL . " AS departement
                FROM Entreprise e
                LEFT JOIN Code_NAF n ON n.Code = e.Code_NAF
                WHERE $where
                ORDER BY e.Nom";

        $requete = self::$pdo->prepare($sql);
        $requete->execute($params);

        return array_map([Entreprise::class, 'depuisLigne'], $requete->fetchAll());
    }

    // Compte les entreprises correspondant aux filtres (mêmes conditions que rechercher).
    public function compter(array $filtres): int {
        [$where, $params] = $this->construireConditions($filtres);

        $requete = self::$pdo->prepare("SELECT COUNT(*) FROM Entreprise e WHERE $where");
        $requete->execute($params);

        return (int)$requete->fetchColumn();
    }

    // Départements présents dans les données, pour le menu déroulant : [code => nom].
    public function listerDepartements(array $noms): array {
        $requete = self::$pdo->query(
            "SELECT DISTINCT " . self::DEPARTEMENT_SQL . " AS code
             FROM Entreprise e
             WHERE e.Affichable = 1 AND e.Est_Active = 1
             HAVING code IS NOT NULL
             ORDER BY code"
        );

        $liste = [];
        foreach ($requete->fetchAll() as $ligne) {
            $liste[$ligne['code']] = $noms[$ligne['code']] ?? '';
        }
        return $liste;
    }

    // Construit la clause WHERE et ses paramètres à partir des filtres.
    private function construireConditions(array $filtres): array {
        $conditions = ['e.Affichable = 1', 'e.Est_Active = 1'];
        $params = [];

        foreach (self::FILTRES_PRESENCE as $cle => $colonne) {
            if (!empty($filtres[$cle])) {
                $conditions[] = "($colonne IS NOT NULL AND $colonne <> '')";
            }
        }

        if (!empty($filtres['departement'])) {
            $conditions[] = '(' . self::DEPARTEMENT_SQL . ') = :departement';
            $params[':departement'] = $filtres['departement'];
        }

        return [implode(' AND ', $conditions), $params];
    }
}
