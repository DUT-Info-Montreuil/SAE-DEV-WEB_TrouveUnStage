<?php
require_once __DIR__ . '/../Commun/BDD.php';
require_once __DIR__ . '/../Model/Offre.php';

use Model\Offre;

class OffreBD extends BDD
{
    public function __construct()
    {
        parent::__construct();
        $this->creerTableSiAbsente();
    }

    // Si la table "offre" manque (ancienne base), on la crée à partir de database.sql
    private function creerTableSiAbsente(): void
    {
        if (self::$pdo->query("SHOW TABLES LIKE 'offre'")->fetch()) {
            return;
        }

        $sql = file_get_contents(__DIR__ . '/../../database.sql');
        $debut = strpos($sql, 'CREATE TABLE IF NOT EXISTS offre');
        $fin = strpos($sql, 'INSERT INTO Utilisateur', $debut);
        [$creation, $insertion] = explode('ENGINE=InnoDB;', substr($sql, $debut, $fin - $debut));

        self::$pdo->exec($creation . 'ENGINE=InnoDB');
        self::$pdo->exec(rtrim(trim($insertion), ';'));
    }

    /**
     * Retourne toutes les offres sous forme d'objets Offre
     * @return Offre[]
     */
    public function listerToutes(): array
    {
        $sql = "SELECT * FROM offre ORDER BY id DESC";
        $requete = self::$pdo->query($sql);
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

        return array_map([Offre::class, 'depuisLigne'], $lignes);
    }

    /**
     * Filtre les offres selon titre, ville, durée max et source.
     * @return Offre[]
     */
    public function filtrerOffres(array $filtres = []): array
    {
        $sql = "SELECT * FROM offre WHERE 1=1";
        $params = [];

        if (!empty($filtres['titre'])) {
            $sql .= " AND titre LIKE :titre";
            $params[':titre'] = '%' . trim((string)$filtres['titre']) . '%';
        }

        if (!empty($filtres['ville'])) {
            $sql .= " AND ville LIKE :ville";
            $params[':ville'] = '%' . trim((string)$filtres['ville']) . '%';
        }

        if (!empty($filtres['duree_max'])) {
            $sql .= " AND duree_semaines IS NOT NULL AND duree_semaines <= :duree_max";
            $params[':duree_max'] = (int)$filtres['duree_max'];
        }

        if (!empty($filtres['source'])) {
            $sql .= " AND source = :source";
            $params[':source'] = trim((string)$filtres['source']);
        }

        $sql .= " ORDER BY id DESC";

        $requete = self::$pdo->prepare($sql);
        $requete->execute($params);
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

        return array_map([Offre::class, 'depuisLigne'], $lignes);
    }
}