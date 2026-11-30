<?php
// Paramètres de connexion MySQL pour le projet en local.
$hote = 'localhost';
$base = 'trouve1stage';
$utilisateur = 'root';
$motDePasse = 'Amine';

try {
    $pdo = new PDO(
        "mysql:host=$hote;dbname=$base;charset=utf8mb4",
        $utilisateur,
        $motDePasse,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    return $pdo;
} catch (PDOException $e) {
    exit("Connexion à la base impossible. Vérifie le serveur MySQL et config/database.php.");
}
