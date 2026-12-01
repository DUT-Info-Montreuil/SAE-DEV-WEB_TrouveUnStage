<?php

namespace Repository;

use Commun\BDD;
use Model\Entreprise;
use PDO;

/**
 * Accès aux données des entreprises (recherche sauvage).
 */
class EntrepriseBD
{
    /** Filtres "présence d'info" => colonne SQL correspondante. */
    private const FILTRES_PRESENCE = [
        'tel'      => 'e.telephone',
        'email'    => 'e.email',
        'carriere' => 'e.lien_page_carriere',
        'site'     => 'e.site',
        'gmaps'    => 'e.lien_gmaps',
    ];

    /**
     * Retourne les entreprises correspondant aux filtres combinés.
     *
     * @return Entreprise[]
     */
    public function rechercher(array $filtres): array
    {
        [$where, $params] = $this->construireConditions($filtres);

        $sql = "SELECT e.id, e.nom, e.siren, e.siege, e.code_postal, e.code_naf,
                       n.libelle AS libelle_naf, e.email, e.telephone, e.site,
                       e.lien_page_carriere, e.lien_gmaps,
                       GROUP_CONCAT(DISTINCT d.nom ORDER BY d.nom SEPARATOR ', ') AS departements
                FROM entreprise e
                LEFT JOIN code_naf n ON n.code = e.code_naf
                LEFT JOIN situe_entreprise se ON se.id_entreprise = e.id
                LEFT JOIN departement d ON d.code = se.code_departement
                WHERE $where
                GROUP BY e.id
                ORDER BY e.nom";

        $requete = BDD::getConnexion()->prepare($sql);
        $requete->execute($params);

        return array_map([Entreprise::class, 'depuisLigne'], $requete->fetchAll());
    }

    /**
     * Compte les entreprises correspondant aux filtres (même logique que rechercher).
     */
    public function compter(array $filtres): int
    {
        [$where, $params] = $this->construireConditions($filtres);

        $sql = "SELECT COUNT(*) FROM entreprise e WHERE $where";

        $requete = BDD::getConnexion()->prepare($sql);
        $requete->execute($params);

        return (int) $requete->fetchColumn();
    }

    /**
     * Liste des départements pour le filtre déroulant.
     */
    public function listerDepartements(): array
    {
        return BDD::getConnexion()
            ->query('SELECT code, nom FROM departement ORDER BY code')
            ->fetchAll();
    }

    /**
     * Construit la clause WHERE et ses paramètres à partir des filtres.
     *
     * @return array{0: string, 1: array}
     */
    private function construireConditions(array $filtres): array
    {
        $conditions = ['e.affichable = 1', 'e.est_active = 1'];
        $params = [];

        foreach (self::FILTRES_PRESENCE as $cle => $colonne) {
            if (!empty($filtres[$cle])) {
                $conditions[] = "($colonne IS NOT NULL AND $colonne <> '')";
            }
        }

        if (!empty($filtres['departement'])) {
            $conditions[] = 'EXISTS (SELECT 1 FROM situe_entreprise s
                                     WHERE s.id_entreprise = e.id
                                       AND s.code_departement = :departement)';
            $params[':departement'] = $filtres['departement'];
        }

        return [implode(' AND ', $conditions), $params];
    }
}
