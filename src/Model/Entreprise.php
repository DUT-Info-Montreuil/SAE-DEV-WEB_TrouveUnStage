<?php
class Entreprise {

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
        public ?string $departement
    ) {
    }

    public static function depuisLigne(array $l): self {
        return new self(
            (int)$l['id'],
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
            $l['departement'] ?? null
        );
    }

    public function departementAffiche(array $noms): string {
        if ($this->departement === null) {
            return '';
        }
        return isset($noms[$this->departement])
            ? $this->departement . ' - ' . $noms[$this->departement]
            : $this->departement;
    }

    public function versFiche(array $noms): array {
        return [
            'id'           => $this->id,
            'nom'          => $this->nom,
            'siren'        => $this->siren,
            'siege'        => $this->siege,
            'codePostal'   => $this->codePostal,
            'secteur'      => trim(($this->codeNaf ?? '') . ' ' . ($this->libelleNaf ?? '')),
            'departements' => $this->departementAffiche($noms),
            'email'        => $this->email,
            'telephone'    => $this->telephone,
            'site'         => $this->site,
            'carriere'     => $this->lienPageCarriere,
            'gmaps'        => $this->lienGmaps,
        ];
    }
}
