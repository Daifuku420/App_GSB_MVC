<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\Medicament;

class MedicamentController extends Controller
{
    public function index(): void
    {
        $this->requireRole('responsable de secteur');

        $message      = $_SESSION['message']      ?? null;
        $message_type = $_SESSION['message_type'] ?? '';
        unset($_SESSION['message'], $_SESSION['message_type']);

        $model      = new Medicament();
        $medicaments = $model->findAll();
        $familles   = $model->findAllFamilies();

        $this->render('medicaments/manage', [
            'medicaments'  => $medicaments,
            'familles'     => $familles,
            'message'      => $message,
            'message_type' => $message_type,
        ], 'admin', 'GSB - Gérer les Médicaments');
    }

    public function store(): void
    {
        $this->requireRole('responsable de secteur');

        try {
            (new Medicament())->create([
                'med_depotlegal'    => $_POST['med_depotlegal']    ?? '',
                'med_nomcommercial' => $_POST['med_nomcommercial'] ?? '',
                'med_composition'   => $_POST['med_composition']   ?? '',
                'med_effets'        => $_POST['med_effets']        ?? '',
                'med_contreindic'   => $_POST['med_contreindic']   ?? '',
                'fam_code'          => $_POST['fam_code']          ?? '',
            ]);
            $_SESSION['message']      = "Médicament ajouté avec succès.";
            $_SESSION['message_type'] = 'success';
        } catch (\PDOException $e) {
            $_SESSION['message']      = "Erreur lors de l'ajout : " . $e->getMessage();
            $_SESSION['message_type'] = 'error';
        }

        $this->redirect('/medicaments');
    }

    public function delete(string $id): void
    {
        $this->requireRole('responsable de secteur');

        try {
            (new Medicament())->delete($id);
            $_SESSION['message']      = "Médicament supprimé avec succès.";
            $_SESSION['message_type'] = 'success';
        } catch (\PDOException $e) {
            $_SESSION['message']      = "Erreur lors de la suppression. Le médicament est probablement référencé dans des échantillons.";
            $_SESSION['message_type'] = 'error';
        }

        $this->redirect('/medicaments');
    }
}
