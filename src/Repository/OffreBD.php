<?php
require_once __DIR__ . '/../Commun/BDD.php';
require_once __DIR__ . '/../Model/Offre.php';

use Model\Offre;

class OffreBD extends BDD
{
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
}