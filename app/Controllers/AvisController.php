<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Database;
use App\Models\Avis;
class AvisController {
    public function creer(): void {
        $id=Auth::required(); $erreur=''; $annonce=(int)($_GET['annonce'] ?? $_POST['annonce'] ?? 0);
        $s=Database::get()->prepare('SELECT a.*,c.id_gardien FROM Annonce a JOIN Candidature c ON c.id_advertisement=a.id_advertisement WHERE a.id_advertisement=? AND c.statut="Acceptée" AND (a.id_proprietaire=? OR c.id_gardien=?)'); $s->execute([$annonce,$id,$id]); $mission=$s->fetch();
        if (!$mission || $mission['date_fin']>date('Y-m-d')) { http_response_code(403); exit('Vous pourrez laisser un avis après une garde effectuée.'); }
        $cible=(int)$mission['id_proprietaire']===$id ? (int)$mission['id_gardien'] : (int)$mission['id_proprietaire'];
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            Auth::csrf(); $note=(int)($_POST['note'] ?? 0); $commentaire=trim((string)($_POST['commentaire'] ?? ''));
            if ($note<1 || $note>5 || $commentaire==='' || strlen($commentaire)>300) $erreur='Choisissez une note entre 1 et 5 et écrivez un commentaire (300 caractères maximum).';
            else { try { Avis::creer($annonce,$id,$cible,$note,$commentaire); header('Location: index.php'); exit; } catch (\PDOException $e) { if ($e->getCode()==='23000') $erreur='Vous avez déjà donné votre avis.'; else throw $e; } }
        }
        $page='avis/create'; require __DIR__.'/../Views/layout.php';
    }
}
