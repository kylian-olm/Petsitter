<?php
namespace App\Models;
use App\Core\Database;
class Candidature {
    public static function creer(int $annonce,int $gardien,string $message): void {
        $s=Database::get()->prepare('INSERT INTO Candidature (id_advertisement,id_gardien,msg,date_candidature) VALUES (?,?,?,CURDATE())'); $s->execute([$annonce,$gardien,$message]);
    }
    public static function parGardien(int $id): array {
        $s=Database::get()->prepare('SELECT c.*,a.titre,a.ville FROM Candidature c JOIN Annonce a ON a.id_advertisement=c.id_advertisement WHERE c.id_gardien=? ORDER BY c.id_candidature DESC'); $s->execute([$id]); return $s->fetchAll();
    }
    public static function parAnnonce(int $id): array {
        $s=Database::get()->prepare('SELECT c.*,u.nom FROM Candidature c JOIN Utilisateur u ON u.id_user=c.id_gardien WHERE c.id_advertisement=? ORDER BY c.id_candidature DESC'); $s->execute([$id]); return $s->fetchAll();
    }
    public static function changerStatut(int $id,int $owner,string $statut): bool {
        $s=Database::get()->prepare('UPDATE Candidature c JOIN Annonce a ON a.id_advertisement=c.id_advertisement SET c.statut=? WHERE c.id_candidature=? AND a.id_proprietaire=? AND a.statut="Ouverte"'); $s->execute([$statut,$id,$owner]);
        if ($s->rowCount() && $statut==='Acceptée') {
            $q=Database::get()->prepare('UPDATE Annonce a JOIN Candidature c ON c.id_advertisement=a.id_advertisement SET a.statut="Pourvue" WHERE c.id_candidature=? AND a.id_proprietaire=?'); $q->execute([$id,$owner]);
            $q=Database::get()->prepare('UPDATE Candidature c JOIN Candidature choisie ON choisie.id_advertisement=c.id_advertisement SET c.statut="Refusée" WHERE choisie.id_candidature=? AND c.id_candidature<>? AND c.statut="En attente"'); $q->execute([$id,$id]);
        }
        return $s->rowCount()>0;
    }
}
