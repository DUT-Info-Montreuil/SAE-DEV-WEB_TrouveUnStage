<?php

namespace Model;
class Offre
{
    public ?int $id = null;
    public string $titre = '';
    public string $ville = '';
    public ?int $dureeSemaines = null;
    public string $source = '';
    public ?string $urlExterne = null;
    public ?string $logo = null;

    public static function depuisLigne(array $ligne): self
    {
        $offre = new self();
        $offre->id = isset($ligne['id']) ? (int)$ligne['id'] : (isset($ligne['ID']) ? (int)$ligne['ID'] : null);
        $offre->titre = (string)($ligne['titre'] ?? $ligne['Titre'] ?? '');
        $offre->ville = (string)($ligne['ville'] ?? $ligne['Ville'] ?? '');
        $duree = $ligne['duree_semaines'] ?? $ligne['Duree_Semaines'] ?? null;
        $offre->dureeSemaines = ($duree !== null && $duree !== '') ? (int)$duree : null;
        $offre->source = (string)($ligne['source'] ?? $ligne['Source'] ?? '');
        $url = $ligne['url_externe'] ?? $ligne['URL_Externe'] ?? null;
        $offre->urlExterne = ($url !== null && trim((string)$url) !== '') ? (string)$url : null;
        $offre->logo = !empty($ligne['logo']) ? trim((string) $ligne['logo']) : null;
        return $offre;
    }
}