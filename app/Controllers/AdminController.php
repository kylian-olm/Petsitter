<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Database;
use App\Models\Avis;
class AdminController {
    private function verifier(): void {
        $id=Auth::required(); $s=Database::get()->prepare('SELECT is_admin FROM Utilisateur WHERE id_user=?'); $s->execute([$id]);
        if (!(bool)$s->fetchColumn()) { http_response_code(403); exit('Accès réservé aux administrateurs.'); }
    }
    public function accueil(): void { $this->verifier(); $stats=[]; foreach (['utilisateurs'=>'Utilisateur','annonces'=>'Annonce','candidatures'=>'Candidature','avis'=>'Avis'] as $key=>$table) $stats[$key]=(int)Database::get()->query('SELECT COUNT(*) FROM '.$table)->fetchColumn(); $page='admin/dashboard'; require __DIR__.'/../Views/layout.php'; }
    public function avis(): void { $this->verifier(); $avis=Avis::signales(); $page='admin/avis'; require __DIR__.'/../Views/layout.php'; }
    public function supprimerAvis(): void { $this->verifier(); Auth::csrf(); Avis::supprimer((int)($_POST['id'] ?? 0)); header('Location: index.php?action=admin-avis'); exit; }
}
