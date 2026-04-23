<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\Visiteur;
use App\Models\Region;

class UserController extends Controller
{
    public function index(): void
    {
        $this->requireRole('responsable de secteur');

        $message      = $_SESSION['message']      ?? null;
        $message_type = $_SESSION['message_type'] ?? '';
        unset($_SESSION['message'], $_SESSION['message_type']);

        $utilisateurs = (new Visiteur())->findAll();

        $this->render('users/list', [
            'utilisateurs' => $utilisateurs,
            'message'      => $message,
            'message_type' => $message_type,
        ], 'admin', 'GSB - Gérer les Utilisateurs');
    }
    public function delete(string $id): void
    {
        $this->requireRole('responsable de secteur');

        $user = $this->sessionUser();
        if ($id === $user['id']) {
            $_SESSION['message']      = "Vous ne pouvez pas supprimer votre propre compte.";
            $_SESSION['message_type'] = 'error';
            $this->redirect('/users');
        }

        try {
            $model = new Visiteur();
            $count = $model->delete($id);
            if ($count > 0) {
                $_SESSION['message']      = "Utilisateur supprimé avec succès.";
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message']      = "L'utilisateur n'a pas pu être supprimé (inexistant ou responsable).";
                $_SESSION['message_type'] = 'error';
            }
        } catch (\PDOException $e) {
            $_SESSION['message']      = "Erreur lors de la suppression. L'utilisateur est probablement référencé dans des comptes-rendus.";
            $_SESSION['message_type'] = 'error';
        }

        $this->redirect('/users');
    }
    public function create(): void
    {
        $this->requireRole('responsable de secteur');

        $message      = $_SESSION['message']      ?? null;
        $message_type = $_SESSION['message_type'] ?? '';
        unset($_SESSION['message'], $_SESSION['message_type']);

        $regions = (new Region())->findAll();

        $this->render('users/create', [
            'regions'      => $regions,
            'message'      => $message,
            'message_type' => $message_type,
        ], 'admin', 'GSB - Créer un Utilisateur');
    }
    public function store(): void
    {
        $this->requireRole('responsable de secteur');

        try {
            (new Visiteur())->create([
                'matricule'    => $_POST['matricule']    ?? '',
                'nom'          => $_POST['nom']          ?? '',
                'prenom'       => $_POST['prenom']       ?? '',
                'adresse'      => $_POST['adresse']      ?? '',
                'cp'           => $_POST['cp']           ?? '',
                'ville'        => $_POST['ville']        ?? '',
                'date_embauche' => $_POST['date_embauche'] ?? '',
                'role'         => $_POST['role']         ?? 'visiteur',
                'reg_code'     => $_POST['reg_code']     ?? '',
                'password'     => $_POST['password']     ?? '',
            ]);
            $prenom = htmlspecialchars($_POST['prenom'] ?? '');
            $nom    = htmlspecialchars($_POST['nom']    ?? '');
            $_SESSION['message']      = "Utilisateur '{$prenom} {$nom}' créé avec succès !";
            $_SESSION['message_type'] = 'success';
        } catch (\PDOException $e) {
            $matricule = htmlspecialchars($_POST['matricule'] ?? '');
            $_SESSION['message']      = $e->getCode() === '23000'
                ? "Erreur : Le matricule '{$matricule}' existe déjà."
                : "Erreur lors de la création : " . $e->getMessage();
            $_SESSION['message_type'] = 'error';
        }

        $this->redirect('/users/create');
    }
    public function edit(string $id): void
    {
        $this->requireRole('responsable de secteur');

        $message      = $_SESSION['message']      ?? null;
        $message_type = $_SESSION['message_type'] ?? '';
        unset($_SESSION['message'], $_SESSION['message_type']);

        $model        = new Visiteur();
        $user_to_edit = $model->findByMatricule($id);

        if (!$user_to_edit || $user_to_edit['vis_role'] === 'responsable de secteur') {
            http_response_code(404);
            (new ErrorController())->notFound();
            return;
        }

        $regions = (new Region())->findAll();

        $this->render('users/edit', [
            'user_to_edit' => $user_to_edit,
            'regions'      => $regions,
            'message'      => $message,
            'message_type' => $message_type,
        ], 'admin', 'GSB - Modifier un Utilisateur');
    }
    public function update(string $id): void
    {
        $this->requireRole('responsable de secteur');

        try {
            $model = new Visiteur();
            $model->update($id, [
                'nom'          => $_POST['nom']          ?? '',
                'prenom'       => $_POST['prenom']       ?? '',
                'adresse'      => $_POST['adresse']      ?? '',
                'cp'           => $_POST['cp']           ?? '',
                'ville'        => $_POST['ville']        ?? '',
                'date_embauche' => $_POST['date_embauche'] ?? '',
                'role'         => $_POST['role']         ?? 'visiteur',
                'reg_code'     => $_POST['reg_code']     ?? '',
            ]);

            $newPass = $_POST['password'] ?? '';
            if (!empty($newPass)) {
                $model->updatePassword($id, $newPass);
            }

            $_SESSION['message']      = "Utilisateur mis à jour avec succès !";
            $_SESSION['message_type'] = 'success';
        } catch (\PDOException $e) {
            $_SESSION['message']      = "Erreur lors de la mise à jour : " . $e->getMessage();
            $_SESSION['message_type'] = 'error';
        }

        $this->redirect('/users/' . urlencode($id) . '/edit');
    }

    public function account(): void
    {
        $this->requireAuth();
        $user = $this->sessionUser();

        $message      = null;
        $message_type = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new Visiteur();
            if (isset($_POST['update_profile'])) {
                $nom    = trim($_POST['nom']    ?? '');
                $prenom = trim($_POST['prenom'] ?? '');

                if (empty($nom) || empty($prenom)) {
                    $message      = "Le nom et le prénom ne peuvent pas être vides.";
                    $message_type = 'error';
                } else {
                    try {
                        $model->updateProfile($user['id'], $nom, $prenom);
                        $_SESSION['user_nom']    = $nom;
                        $_SESSION['user_prenom'] = $prenom;
                        $message      = "Vos informations ont été mises à jour avec succès.";
                        $message_type = 'success';
                    } catch (\PDOException $e) {
                        $message      = "Erreur lors de la mise à jour : " . $e->getMessage();
                        $message_type = 'error';
                    }
                }
            }
            if (isset($_POST['update_password'])) {
                $current  = $_POST['current_password']  ?? '';
                $new      = $_POST['new_password']       ?? '';
                $confirm  = $_POST['confirm_password']   ?? '';

                if (empty($current) || empty($new) || empty($confirm)) {
                    $message      = "Veuillez remplir tous les champs pour changer le mot de passe.";
                    $message_type = 'error';
                } elseif ($new !== $confirm) {
                    $message      = "Le nouveau mot de passe et sa confirmation ne correspondent pas.";
                    $message_type = 'error';
                } else {
                    $userData = $model->findByMatricule($user['id']);
                    if ($userData && password_verify($current, $userData['vis_password'])) {
                        $model->updatePassword($user['id'], $new);
                        session_destroy();
                        $this->redirect('/');
                    } else {
                        $message      = "Le mot de passe actuel est incorrect.";
                        $message_type = 'error';
                    }
                }
            }
        }

        $model        = new Visiteur();
        $userDetails  = $model->findByMatricule($user['id']);

        $this->render('users/account', [
            'user_details' => $userDetails,
            'message'      => $message,
            'message_type' => $message_type,
        ], 'account', 'GSB - Mon Compte');
    }
}
