<?php

namespace Model;

/**
 * Représente une entreprise de la base (table entreprise).
 */
class Entreprise
{
    public function __construct(
        public int $id,
        public string $nom,
        public ?string $siren,
        public ?string $siege,
        public ?string $codePostal,
        public ?string $codeNaf,
        public ?string $libelleNaf,
        public ?string $email,
        public ?string $telephone,
        public ?string $site,
        public ?string $lienPageCarriere,
        public ?string $lienGmaps,
        public array $departements = []
    ) {
    }

    /**
     * Construit une entreprise à partir d'une ligne SQL.
     */
    public static function depuisLigne(array $l): self
    {
        return new self(
            (int) $l['id'],
            $l['nom'],
            $l['siren'] ?? null,
            $l['siege'] ?? null,
            $l['code_postal'] ?? null,
            $l['code_naf'] ?? null,
            $l['libelle_naf'] ?? null,
            $l['email'] ?? null,
            $l['telephone'] ?? null,
            $l['site'] ?? null,
            $l['lien_page_carriere'] ?? null,
            $l['lien_gmaps'] ?? null,
            !empty($l['departements']) ? explode(', ', $l['departements']) : []
        );
    }

    /**
     * Données complètes de la fiche, destinées à la fenêtre de détail (JSON).
     */
    public function versFiche(): array
    {
        return [
            'id'           => $this->id,
            'nom'          => $this->nom,
            'siren'        => $this->siren,
            'siege'        => $this->siege,
            'codePostal'   => $this->codePostal,
            'secteur'      => trim(($this->codeNaf ?? '') . ' ' . ($this->libelleNaf ?? '')),
            'departements' => implode(', ', $this->departements),
            'email'        => $this->email,
            'telephone'    => $this->telephone,
            'site'         => $this->site,
            'carriere'     => $this->lienPageCarriere,
            'gmaps'        => $this->lienGmaps,
        ];
    }
}
