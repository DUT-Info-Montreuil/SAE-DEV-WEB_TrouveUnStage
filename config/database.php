<?php

try {
    $db = new PDO("mysql:host=localhost;dbname=trouve1stage;charset=utf8", "app_stage", "secret");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}