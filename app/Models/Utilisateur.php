<?php
namespace App\Models;
use App\Core\Database;
class Utilisateur {
    public static function parEmail(string $email): ?array {
        $s=Database::get()->prepare('SELECT * FROM Utilisateur WHERE email = ?'); $s->execute([$email]); return $s->fetch() ?: null;
    }
    public static function parId(int $id): ?array {
        $s=Database::get()->prepare('SELECT id_user, nom, email, is_proprietaire, is_gardien FROM Utilisateur WHERE id_user = ?'); $s->execute([$id]); return $s->fetch() ?: null;
    }
    public static function creer(string $nom,string $email,string $password): void {
        $s=Database::get()->prepare('INSERT INTO Utilisateur (nom,email,pwd,is_proprietaire,is_gardien) VALUES (?,?,?,1,1)');
        $s->execute([$nom,$email,password_hash($password,PASSWORD_DEFAULT)]);
    }
}
