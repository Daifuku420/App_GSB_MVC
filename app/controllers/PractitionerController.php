<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\Praticien;

class PractitionerController extends Controller
{
    public function index(): void
    {
        $this->requireRole('responsable de secteur');

        $message      = $_SESSION['message']      ?? null;
        $message_type = $_SESSION['message_type'] ?? '';
        unset($_SESSION['message'], $_SESSION['message_type']);

        $praticiens = (new Praticien())->findAll();

        $this->render('practitioners/manage', [
            'praticiens'   => $praticiens,
            'message'      => $message,
            'message_type' => $message_type,
        ], 'admin', 'GSB - Gérer les Praticiens');
    }

    public function store(): void
    {
        $this->requireRole('responsable de secteur');

        $coef = (float) ($_POST['pra_coefconfiance'] ?? 0);
        if ($coef < 0) {
            $_SESSION['message']      = "Il n'est pas possible d'avoir un coef de confiance négatif!";
            $_SESSION['message_type'] = 'error';
            $this->redirect('/practitioners');
        }

        try {
            (new Praticien())->create([
                'pra_nom'           => $_POST['pra_nom']           ?? '',
                'pra_prenom'        => $_POST['pra_prenom']        ?? '',
                'pra_adresse'       => $_POST['pra_adresse']       ?? '',
                'pra_cp'            => $_POST['pra_cp']            ?? '',
                'pra_ville'         => $_POST['pra_ville']         ?? '',
                'pra_coefconfiance' => $coef,
            ]);
            $_SESSION['message']      = "Praticien ajouté avec succès.";
            $_SESSION['message_type'] = 'success';
        } catch (\PDOException $e) {
            $_SESSION['message']      = "Erreur lors de l'ajout : " . $e->getMessage();
            $_SESSION['message_type'] = 'error';
        }

        $this->redirect('/practitioners');
    }

    public function delete(string $id): void
    {
        $this->requireRole('responsable de secteur');

        try {
            (new Praticien())->delete((int) $id);
            $_SESSION['message']      = "Praticien supprimé avec succès.";
            $_SESSION['message_type'] = 'success';
        } catch (\PDOException $e) {
            $_SESSION['message']      = "Erreur lors de la suppression. Le praticien est probablement référencé dans des comptes-rendus.";
            $_SESSION['message_type'] = 'error';
        }

        $this->redirect('/practitioners');
    }
}
