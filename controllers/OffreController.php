<?php
require_once 'models/Offre.php';

class OffreController{
    public function lister($db){
        $offres = Offre::getAllOffres($db);
        require_once 'views/offres/liste.php';
    }
}