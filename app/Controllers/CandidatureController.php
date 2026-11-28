<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Models\Annonce;
use App\Models\Candidature;
class CandidatureController {
    public function postuler(): void {
        $id=Auth::required(); Auth::csrf(); $annonce=Annonce::parId((int)($_POST['annonce'] ?? 0)); $msg=trim((string)($_POST['message'] ?? ''));
        if (!$annonce || $annonce['statut']!=='Ouverte' || (int)$annonce['id_proprietaire']===$id || $msg==='' || strlen($msg)>300) { http_response_code(400); exit('Candidature invalide.'); }
        try { Candidature::creer((int)$annonce['id_advertisement'],$id,$msg); } catch (\PDOException $e) { if ($e->getCode()==='23000') { http_response_code(409); exit('Vous avez déjà postulé à cette annonce.'); } throw $e; }
        header('Location: index.php?action=mes-candidatures'); exit;
    }
    public function mesCandidatures(): void { $candidatures=Candidature::parGardien(Auth::required()); $page='candidatures/index'; require __DIR__.'/../Views/layout.php'; }
    public function pourAnnonce(): void {
        $id=Auth::required(); $annonce=Annonce::parId((int)($_GET['id'] ?? 0));
        if (!$annonce || (int)$annonce['id_proprietaire']!==$id) { http_response_code(403); exit('Accès interdit'); }
        $candidatures=Candidature::parAnnonce((int)$annonce['id_advertisement']); $page='candidatures/show'; require __DIR__.'/../Views/layout.php';
    }
    public function statut(): void {
        $id=Auth::required(); Auth::csrf(); $statut=(string)($_POST['statut'] ?? '');
        if (!in_array($statut,['Acceptée','Refusée'],true)) { http_response_code(400); exit('Statut invalide'); }
        Candidature::changerStatut((int)($_POST['id'] ?? 0),$id,$statut);
        header('Location: index.php?action=mes-annonces'); exit;
    }
}
