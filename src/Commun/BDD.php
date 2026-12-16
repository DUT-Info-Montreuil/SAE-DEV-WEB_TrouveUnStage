<?php
// Cette classe ouvre une seule connexion PDO, partagée par les repositories.
abstract class BDD {
    protected static ?PDO $pdo = null;

    public function __construct() {
        if (self::$pdo === null) {
            self::$pdo = require __DIR__ . '/../../config/database.php';
        }
    }
}
