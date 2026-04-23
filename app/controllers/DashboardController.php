<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\RapportVisite;
use App\Models\Praticien;
use App\Models\Visiteur;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $user = $this->sessionUser();

        if ($user['role'] === 'responsable de secteur') {
            $this->redirect('/admin');
        }

        $rapportModel   = new RapportVisite();
        $praticienModel = new Praticien();
        $visiteurModel  = new Visiteur();

        $cr_ce_mois         = $rapportModel->countThisMonth($user['id']);
        $visites_cette_annee = $rapportModel->countThisYear($user['id']);
        $confiance_moyenne  = $rapportModel->getAverageConfidence($user['id']);
        $derniere_visite_date = $rapportModel->getLastVisitDate($user['id']);

        $derniere_visite_texte = 'N/A';
        if ($derniere_visite_date) {
            $today      = new \DateTime();
            $last_visit = new \DateTime($derniere_visite_date);
            $diff       = $today->diff($last_visit);
            $derniere_visite_texte = $diff->days === 0
                ? "Aujourd'hui"
                : $diff->days . ' jour' . ($diff->days > 1 ? 's' : '');
        }

        $userRegion = '';
        if ($user['is_admin'] && $user['role'] === 'délégué régional') {
            $userRegion = $visiteurModel->getRegionCode($user['id']) ?: '';
        }

        $praticiens_visites = $praticienModel->findLastVisits(
            $user['id'],
            $user['is_admin'],
            $user['role'],
            $userRegion
        );

        $alertes = [];
        $threshold = new \DateTime('-8 months');
        foreach ($praticiens_visites as $pv) {
            if ($pv['derniere_visite'] === null || new \DateTime($pv['derniere_visite']) < $threshold) {
                $alertes[] = "Praticien " . htmlspecialchars($pv['pra_nom'])
                    . " : Non visité depuis plus de 8 mois (Périodicité dépassée).";
            }
        }

        $this->render('dashboard/index', [
            'cr_ce_mois'            => $cr_ce_mois,
            'visites_cette_annee'   => $visites_cette_annee,
            'confiance_moyenne'     => $confiance_moyenne,
            'derniere_visite_texte' => $derniere_visite_texte,
            'alertes'               => $alertes,
        ], 'dashboard', 'GSB - Tableau de Bord');
    }
}
