<?php
namespace App\Models;
use App\Core\Database;
class Avis {
    public static function creer(int $annonce,int $auteur,int $cible,int $note,string $commentaire): void {
        $s=Database::get()->prepare('INSERT INTO Avis (id_advertisement,id_auteur,id_cible,note,commentaire,date_avis) VALUES (?,?,?,?,?,CURDATE())'); $s->execute([$annonce,$auteur,$cible,$note,$commentaire]);
    }
    public static function signales(): array { return Database::get()->query('SELECT v.*,u.nom AS auteur FROM Avis v JOIN Utilisateur u ON u.id_user=v.id_auteur ORDER BY v.id_avis DESC')->fetchAll(); }
    public static function supprimer(int $id): void { $s=Database::get()->prepare('DELETE FROM Avis WHERE id_avis=?'); $s->execute([$id]); }
}
