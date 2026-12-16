<?php
// Un objet Filtre représente une ligne de la table Filtre_Entreprise.
class Filtre {

    public function __construct(
        public int $id,
        public string $nom,
        public bool $tel,
        public bool $email,
        public bool $carriere,
        public bool $site,
        public bool $gmaps,
        public string $departement
    ) {
    }

    // Construit un filtre à partir d'une ligne SQL (colonnes renommées par le repository).
    public static function depuisLigne(array $l): self {
        return new self(
            (int)$l['id'],
            $l['nom'],
            (bool)$l['tel'],
            (bool)$l['email'],
            (bool)$l['carriere'],
            (bool)$l['site'],
            (bool)$l['gmaps'],
            $l['departement'] ?? ''
        );
    }

    // Paramètres d'URL qui relancent la recherche avec ce filtre (seuls les critères actifs sont gardés).
    public function versParametres(): array {
        return array_filter([
            'tel'         => $this->tel,
            'email'       => $this->email,
            'carriere'    => $this->carriere,
            'site'        => $this->site,
            'gmaps'       => $this->gmaps,
            'departement' => $this->departement,
        ]);
    }
}
