<?php
/**
 * Point d'entrée unique : autoload minimal + routage par paramètre ?page=
 */

require_once __DIR__ . '/../src/Commun/fonctions.php';

// Autoload : Namespace\Classe => src/Namespace/Classe.php
spl_autoload_register(function (string $classe): void {
    $fichier = __DIR__ . '/../src/' . str_replace('\\', '/', $classe) . '.php';
    if (is_file($fichier)) {
        require_once $fichier;
    }
});

use Controller\EntrepriseController;

$page = $_GET['page'] ?? 'entreprises';

switch ($page) {
    case 'entreprises':
        (new EntrepriseController())->liste();
        break;

    default:
        http_response_code(404);
        echo 'Page introuvable.';
}
