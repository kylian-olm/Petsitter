<?php
namespace App\Models;
use App\Core\Database;
class Annonce {
    public static function liste(string $ville='',string $animal=''): array {
        $sql="SELECT a.*, u.nom AS proprietaire FROM Annonce a JOIN Utilisateur u ON u.id_user=a.id_proprietaire WHERE a.statut='Ouverte'";
        $params=[];
        if ($ville!=='') { $sql.=' AND a.ville LIKE ?'; $params[]='%'.$ville.'%'; }
        if ($animal!=='') { $sql.=' AND a.type_animal=?'; $params[]=$animal; }
        $s=Database::get()->prepare($sql.' ORDER BY a.date_debut ASC'); $s->execute($params); return $s->fetchAll();
    }
    public static function parId(int $id): ?array {
        $s=Database::get()->prepare('SELECT a.*,u.nom AS proprietaire FROM Annonce a JOIN Utilisateur u ON u.id_user=a.id_proprietaire WHERE a.id_advertisement=?'); $s->execute([$id]); return $s->fetch() ?: null;
    }
    public static function parProprietaire(int $id): array {
        $s=Database::get()->prepare('SELECT a.*, (SELECT COUNT(*) FROM Candidature c WHERE c.id_advertisement=a.id_advertisement) AS candidats FROM Annonce a WHERE id_proprietaire=? ORDER BY id_advertisement DESC'); $s->execute([$id]); return $s->fetchAll();
    }
    public static function creer(int $owner,array $data): void {
        $s=Database::get()->prepare('INSERT INTO Annonce (id_proprietaire,titre,type_animal,ville,date_debut,date_fin,descript) VALUES (?,?,?,?,?,?,?)');
        $s->execute([$owner,$data['titre'],$data['type_animal'],$data['ville'],$data['date_debut'],$data['date_fin'],$data['descript']]);
    }
}
