<?php
class Signalement {

    public static function trouverUtilisateur($db, $id) {
        $stmt = $db->prepare("SELECT ID, Nom, `Prénom` FROM Utilisateur WHERE ID = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function ajouter($db, $idSignalant, $idSignale, $motif) {
        $id = uniqid('SIG');

        $stmt = $db->prepare(
            "INSERT INTO Signalement (ID, Motif, Date_, Etat, ID_1, ID_2)
             VALUES (?, ?, CURDATE(), 'En attente', ?, ?)"
        );
        $stmt->execute([$id, $motif, $idSignalant, $idSignale]);
    }
}