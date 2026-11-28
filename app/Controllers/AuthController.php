<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Models\Utilisateur;
class AuthController {
    public function connexion(): void {
        $erreur='';
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            Auth::csrf(); $user=Utilisateur::parEmail(trim((string)($_POST['email'] ?? '')));
            if ($user && password_verify((string)($_POST['password'] ?? ''),$user['pwd'])) {
                session_regenerate_id(true); $_SESSION['user_id']=(int)$user['id_user']; header('Location: index.php'); exit;
            }
            $erreur='Adresse ou mot de passe incorrect.';
        }
        $page='auth/login'; require __DIR__.'/../Views/layout.php';
    }
    public function inscription(): void {
        $erreur='';
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            Auth::csrf(); $nom=trim((string)($_POST['nom'] ?? '')); $email=trim((string)($_POST['email'] ?? '')); $pwd=(string)($_POST['password'] ?? '');
            if ($nom==='' || strlen($nom)>200 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pwd)<8) $erreur='Renseignez un nom, un email valide et un mot de passe de 8 caractères minimum.';
            elseif (Utilisateur::parEmail($email)) $erreur='Cet email est déjà utilisé.';
            else { Utilisateur::creer($nom,$email,$pwd); $user=Utilisateur::parEmail($email); session_regenerate_id(true); $_SESSION['user_id']=(int)$user['id_user']; header('Location: index.php'); exit; }
        }
        $page='auth/register'; require __DIR__.'/../Views/layout.php';
    }
    public function deconnexion(): void { Auth::csrf(); $_SESSION=[]; session_destroy(); header('Location: index.php'); exit; }
}
