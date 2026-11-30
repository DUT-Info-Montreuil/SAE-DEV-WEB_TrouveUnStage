<?php
require_once 'config/database.php';
require_once 'controllers/OffreController.php';

$controller = new OffreController();
$controller->lister($db);