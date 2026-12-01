<?php
// Cette classe ouvre une seule connexion PDO, partagée par les repositories.
abstract class BDD {
    protected static ?PDO $pdo = null;

    public function __construct() {
        if (self::$pdo === null) {
            self::$pdo = require __DIR__ . '/../../config/database.php';
        }

namespace Commun;

use PDO;
use PDOException;

/**
 * Fournit une connexion PDO unique (singleton) à la base de données.
 */
class BDD
{
    private static ?PDO $connexion = null;

    public static function getConnexion(): PDO
    {
        if (self::$connexion === null) {
            $c = require __DIR__ . '/../../config/database.php';
            $dsn = "mysql:host={$c['hote']};port={$c['port']};dbname={$c['base']};charset={$c['charset']}";

            try {
                self::$connexion = new PDO($dsn, $c['user'], $c['mdp'], [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                exit('Connexion à la base de données impossible.');
            }
        }

        return self::$connexion;
    }
}
