<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\RapportVisite;
use App\Models\Praticien;
use App\Models\Medicament;
use App\Models\Visiteur;
use App\Models\Region;

class ReportController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $user = $this->sessionUser();

        if ($user['role'] === 'responsable de secteur') {
            $this->redirect('/reports/admin');
        }

        $filters  = [
            'pra_num'    => $_GET['pra_num']    ?? '',
            'date_debut' => $_GET['date_debut'] ?? '',
            'date_fin'   => $_GET['date_fin']   ?? '',
        ];

        $rapportModel   = new RapportVisite();
        $praticienModel = new Praticien();

        $rapports      = $rapportModel->findByUser($user['id'], $filters);
        $all_praticiens = $praticienModel->findAllBasic();

        $this->render('reports/list', [
            'rapports'      => $rapports,
            'all_praticiens' => $all_praticiens,
            'filters'       => $filters,
        ], 'reports', 'GSB - Consultation des CR');
    }
    public function create(): void
    {
        $this->requireAuth();
        if ($this->sessionUser()['role'] === 'responsable de secteur') {
            $this->redirect('/reports/admin');
        }

        $praticienModel  = new Praticien();
        $medicamentModel = new Medicament();

        $this->render('reports/create', [
            'praticiens'  => $praticienModel->findAllBasic(),
            'medicaments' => $medicamentModel->findAllBasic(),
        ], 'create_report', 'GSB - Saisie Compte-Rendu');
    }
    public function store(): void
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/reports/create');
        }

        $user              = $this->sessionUser();
        $rap_coefconfiance = (float) ($_POST['coef_confiance'] ?? 0);
        $rap_motif         = $_POST['motif'] ?? '';
        $rap_bilan         = trim($_POST['bilan'] ?? '');
        $pra_num           = $_POST['pra_num'] ?? '';
        $rap_date          = $_POST['date_visite'] ?? '';
        $echantillons      = $_POST['echantillons'] ?? [];

        if ($rap_coefconfiance < 0) {
            $_SESSION['error_message'] = "Le coefficient de confiance ne peut pas être négatif.";
            $this->redirect('/reports/create');
        }

        if ($rap_motif === 'autre') {
            $rap_motif = !empty($_POST['precision_motif'])
                ? trim($_POST['precision_motif'])
                : 'Autre';
        }

        try {
            $model = new RapportVisite();
            $model->create([
                'vis_matricule'    => $user['id'],
                'pra_num'          => $pra_num,
                'rap_date'         => $rap_date,
                'rap_bilan'        => $rap_bilan,
                'rap_motif'        => $rap_motif,
                'rap_coefconfiance' => $rap_coefconfiance,
                'echantillons'     => is_array($echantillons) ? $echantillons : [],
            ]);
            $_SESSION['success_message'] = "Le compte-rendu a été enregistré avec succès.";
            $this->redirect('/reports');
        } catch (\Exception $e) {
            error_log("Erreur CR : " . $e->getMessage());
            $_SESSION['error_message'] = "Une erreur est survenue lors de l'enregistrement.";
            $this->redirect('/reports/create');
        }
    }
    public function show(string $id): void
    {
        $this->requireAuth();
        $user = $this->sessionUser();

        if (!ctype_digit($id)) {
            http_response_code(404);
            (new ErrorController())->notFound();
            return;
        }

        $model   = new RapportVisite();
        $rapport = $model->findById((int) $id);

        if (!$rapport) {
            http_response_code(404);
            (new ErrorController())->notFound();
            return;
        }

        if (!$user['is_admin'] && $rapport['vis_matricule'] !== $user['id']) {
            http_response_code(403);
            (new ErrorController())->forbidden();
            return;
        }

        if ($user['role'] === 'délégué régional') {
            $visiteurModel = new Visiteur();
            $userRegion    = $visiteurModel->getRegionCode($user['id']);
            if ($rapport['reg_code'] !== $userRegion) {
                http_response_code(403);
                (new ErrorController())->forbidden();
                return;
            }
        }

        $echantillons = $model->findEchantillonsByRapport((int) $id);

        $this->render('reports/detail', [
            'rapport'      => $rapport,
            'echantillons' => $echantillons,
        ], 'reports', 'GSB - Détail du CR');
    }
    public function adminList(): void
    {
        $this->requireRole('responsable de secteur');

        $filters = [
            'vis_matricule' => $_GET['vis_matricule'] ?? '',
            'reg_code'      => $_GET['reg_code']      ?? '',
            'pra_num'       => $_GET['pra_num']       ?? '',
            'date_debut'    => $_GET['date_debut']    ?? '',
            'date_fin'      => $_GET['date_fin']      ?? '',
        ];

        $rapportModel   = new RapportVisite();
        $praticienModel = new Praticien();
        $visiteurModel  = new Visiteur();
        $regionModel    = new Region();

        $rapports       = $rapportModel->findAll($filters);
        $all_praticiens  = $praticienModel->findAllBasic();
        $all_visitors   = $visiteurModel->findAllNonAdmin();
        $all_regions    = $regionModel->findAll();

        $this->render('reports/admin_list', [
            'rapports'      => $rapports,
            'all_praticiens' => $all_praticiens,
            'all_visitors'  => $all_visitors,
            'all_regions'   => $all_regions,
            'filters'       => $filters,
        ], 'admin', 'GSB - Consultation des CR (Admin)');
    }

    public function regionList(): void
    {
        $this->requireAuth();
        $user = $this->sessionUser();

        if (!$user['is_admin']) {
            http_response_code(403);
            (new ErrorController())->forbidden();
            return;
        }

        $rapportModel  = new RapportVisite();
        $regionModel   = new Region();
        $visiteurModel = new Visiteur();

        $filters = [
            'date_debut' => $_GET['date_debut'] ?? '',
            'date_fin'   => $_GET['date_fin']   ?? '',
        ];

        $regions_in_sector   = [];
        $selected_region_code = $_GET['reg_code'] ?? '';
        $rapports            = [];

        if ($user['role'] === 'responsable de secteur') {
            $regions_in_sector = $regionModel->findBySectorOfUser($user['id']);
            if (!empty($selected_region_code)) {
                $rapports = $rapportModel->findByRegion($selected_region_code, $filters);
            }
        } else {
            $userRegion = $visiteurModel->getRegionCode($user['id']) ?: '';
            $rapports   = $rapportModel->findByRegion($userRegion, $filters);
        }

        $this->render('reports/region_list', [
            'rapports'            => $rapports,
            'regions_in_sector'   => $regions_in_sector,
            'selected_region_code' => $selected_region_code,
            'filters'             => $filters,
        ], 'admin', 'GSB - Rapports de la Région');
    }
}
