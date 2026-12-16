<?php
require_once __DIR__ . '/../Repository/OffreBD.php';

class OffreController {

    private OffreBD $bd;

    public function __construct(OffreBD $bd) {
        $this->bd = $bd;
    }

    public function liste(): void {
        $offres = $this->bd->listerToutes();
        require __DIR__ . '/../View/liste_offres.php';
    }
}