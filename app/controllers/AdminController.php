<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\RapportVisite;
use App\Models\Praticien;
use App\Models\Medicament;
use App\Models\Visiteur;

class AdminController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $user = $this->sessionUser();

        if (!$user['is_admin']) {
            http_response_code(403);
            (new ErrorController())->forbidden();
            return;
        }

        $this->render('dashboard/admin', [], 'admin', "GSB - Panneau d'Administration");
    }
    public function samples(): void
    {
        $this->requireRole('responsable de secteur');

        $filters = [
            'date_debut'    => $_GET['date_debut']    ?? '',
            'date_fin'      => $_GET['date_fin']      ?? '',
            'vis_matricule' => $_GET['vis_matricule'] ?? '',
            'pra_num'       => $_GET['pra_num']       ?? '',
            'med_depotlegal' => $_GET['med_depotlegal'] ?? '',
        ];

        $error_message = null;
        if (!empty($filters['date_debut']) && !empty($filters['date_fin'])) {
            if ($filters['date_debut'] > $filters['date_fin']) {
                $error_message = "Erreur : La date de début ne peut pas être postérieure à la date de fin.";
            }
        }

        $echantillons_distribues = [];
        if (!$error_message) {
            $echantillons_distribues = (new RapportVisite())->findEchantillons($filters);
        }

        $all_visitors   = (new Visiteur())->findAllNonAdmin();
        $all_praticiens  = (new Praticien())->findAllForDropdown();
        $all_medicaments = (new Medicament())->findAllBasic();

        $this->render('admin/samples', [
            'echantillons_distribues' => $echantillons_distribues,
            'all_visitors'            => $all_visitors,
            'all_praticiens'          => $all_praticiens,
            'all_medicaments'         => $all_medicaments,
            'filters'                 => $filters,
            'error_message'           => $error_message,
        ], 'admin', 'GSB - Suivi des Échantillons');
    }

    public function exportCsv(): void
    {
        $this->requireRole('responsable de secteur');

        $rows = (new RapportVisite())->findForCsv();

        $filename  = "rapports_visite.csv";
        $delimiter = ",";
        $f = fopen('php://memory', 'w');

        if (!empty($rows)) {
            fputcsv($f, array_keys($rows[0]), $delimiter);
            foreach ($rows as $row) {
                fputcsv($f, $row, $delimiter);
            }
        }

        fseek($f, 0);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        fpassthru($f);
        fclose($f);
        exit();
    }

    public function passwordHash(): void
    {
        $this->requireAuth();
        $user = $this->sessionUser();

        if (!$user['is_admin']) {
            http_response_code(403);
            (new ErrorController())->forbidden();
            return;
        }

        $hash = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['password'])) {
            $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }

        $this->render('admin/password_hash', [
            'hash' => $hash,
        ], 'admin', 'GSB - Générateur de Hash');
    }
}
