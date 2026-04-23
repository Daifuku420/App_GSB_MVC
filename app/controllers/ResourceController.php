<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\Praticien;
use App\Models\Medicament;

class ResourceController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $praticiens  = (new Praticien())->findAllPublic();
        $medicaments = (new Medicament())->findAllWithComposition();

        $this->render('resources/index', [
            'praticiens'  => $praticiens,
            'medicaments' => $medicaments,
        ], 'resources', 'GSB - Ressources');
    }
}
