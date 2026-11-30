<?php
class Offre {
    public static function getAllOffres($db){
        $stmt = $db->query("SELECT * FROM offre");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }
}