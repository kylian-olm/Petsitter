<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Models\Annonce;
class AnnonceController {
    public function liste(): void { $annonces=Annonce::liste(trim($_GET['ville'] ?? ''),trim($_GET['animal'] ?? '')); $page='annonces/index'; require __DIR__.'/../Views/layout.php'; }
    public function voir(): void { $annonce=Annonce::parId((int)($_GET['id'] ?? 0)); if (!$annonce) { http_response_code(404); exit('Annonce introuvable'); } $page='annonces/show'; require __DIR__.'/../Views/layout.php'; }
    public function creer(): void {
        $id=Auth::required(); $erreur='';
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            Auth::csrf(); $data=[];
            foreach (['titre','type_animal','ville','date_debut','date_fin','descript'] as $key) $data[$key]=trim((string)($_POST[$key] ?? ''));
            if (in_array('', $data,true) || strlen($data['descript'])>300 || strlen($data['titre'])>200 || !in_array($data['type_animal'],['Chien','Chat','Autre'],true) || !self::date($data['date_debut']) || !self::date($data['date_fin']) || $data['date_debut']>$data['date_fin']) $erreur='Vérifiez les champs et les dates.';
            else { Annonce::creer($id,$data); header('Location: index.php?action=mes-annonces'); exit; }
        }
        $page='annonces/create'; require __DIR__.'/../Views/layout.php';
    }
    private static function date(string $value): bool { $d=\DateTime::createFromFormat('!Y-m-d',$value); return $d && $d->format('Y-m-d')===$value; }
    public function mesAnnonces(): void { $annonces=Annonce::parProprietaire(Auth::required()); $page='annonces/mine'; require __DIR__.'/../Views/layout.php'; }
}
