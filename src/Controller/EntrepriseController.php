<?php

namespace Controller;

use Repository\EntrepriseBD;

/**
 * Gère la recherche d'entreprises : liste, nombre de résultats et filtres.
 */
class EntrepriseController
{
    private EntrepriseBD $repository;

    public function __construct()
    {
        $this->repository = new EntrepriseBD();
    }

    /**
     * Page de recherche : lit les filtres (GET), interroge la base, affiche la vue.
     */
    public function liste(): void
    {
        $filtres = $this->lireFiltres($_GET);

        afficherVue('liste_entreprises', [
            'filtres'      => $filtres,
            'entreprises'  => $this->repository->rechercher($filtres),
            'nombre'       => $this->repository->compter($filtres),
            'departements' => $this->repository->listerDepartements(),
        ]);
    }

    /**
     * Nettoie et normalise les filtres reçus dans l'URL.
     */
    private function lireFiltres(array $entree): array
    {
        $filtres = [];

        foreach (['tel', 'email', 'carriere', 'site', 'gmaps'] as $cle) {
            $filtres[$cle] = isset($entree[$cle]) && $entree[$cle] === '1';
        }

        $dept = trim($entree['departement'] ?? '');
        $filtres['departement'] = preg_match('/^[0-9AB]{2,3}$/', $dept) ? $dept : '';

        return $filtres;
    }
}
