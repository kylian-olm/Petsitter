<?php
namespace App\Core;
class Auth {
    public static function id(): ?int { return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null; }
    public static function required(): int {
        if (!self::id()) { header('Location: index.php?action=connexion'); exit; }
        return self::id();
    }
    public static function csrf(): void {
        if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) {
            http_response_code(403); exit('Formulaire expiré. Rechargez la page.');
        }
    }
}
