<?php
session_start();
spl_autoload_register(function(string $class): void {
    if (str_starts_with($class,'App\\')) {
        $file=__DIR__.'/../app/'.str_replace('\\','/',substr($class,4)).'.php';
        if (is_file($file)) require $file;
    }
});
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
use App\Controllers\AnnonceController;
use App\Controllers\AuthController;
use App\Controllers\CandidatureController;
use App\Controllers\AvisController;
use App\Controllers\AdminController;
$routes=[
 'liste'=>[AnnonceController::class,'liste','GET'], 'annonce'=>[AnnonceController::class,'voir','GET'],
 'creer'=>[AnnonceController::class,'creer','ANY'], 'mes-annonces'=>[AnnonceController::class,'mesAnnonces','GET'],
 'connexion'=>[AuthController::class,'connexion','ANY'], 'inscription'=>[AuthController::class,'inscription','ANY'], 'deconnexion'=>[AuthController::class,'deconnexion','POST'],
 'postuler'=>[CandidatureController::class,'postuler','POST'], 'mes-candidatures'=>[CandidatureController::class,'mesCandidatures','GET'],
 'candidatures'=>[CandidatureController::class,'pourAnnonce','GET'], 'statut-candidature'=>[CandidatureController::class,'statut','POST'],
 'avis'=>[AvisController::class,'creer','ANY'], 'admin'=>[AdminController::class,'accueil','GET'],
 'admin-avis'=>[AdminController::class,'avis','GET'], 'supprimer-avis'=>[AdminController::class,'supprimerAvis','POST'],
];
$action=$_GET['action'] ?? 'liste';
if (!isset($routes[$action])) { http_response_code(404); exit('Page introuvable'); }
[$class,$method,$verb]=$routes[$action];
if ($verb!=='ANY' && $_SERVER['REQUEST_METHOD']!==$verb) { http_response_code(405); exit('Méthode non autorisée'); }
try { (new $class())->$method(); }
catch (PDOException $e) { http_response_code(500); exit('Erreur de base de données. Vérifiez la configuration dans config/database.php.'); }
