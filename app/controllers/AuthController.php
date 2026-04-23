<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\Visiteur;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailerException;

class AuthController extends Controller
{
    public function login(): void
    {
        if (isset($_SESSION['user_id'])) {
            $role = $_SESSION['user_role'] ?? '';
            $this->redirect($role === 'responsable de secteur' ? '/admin' : '/dashboard');
        }

        $erreur = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifiant   = trim($_POST['identifiant']   ?? '');
            $mot_de_passe  = trim($_POST['mot_de_passe']  ?? '');

            if (empty($identifiant) || empty($mot_de_passe)) {
                $erreur = "Veuillez remplir tous les champs.";
            } else {
                $model = new Visiteur();
                $user  = $model->findByMatricule($identifiant);

                if ($user && password_verify($mot_de_passe, $user['vis_password'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id']     = $user['vis_matricule'];
                    $_SESSION['user_prenom'] = $user['vis_prenom'];
                    $_SESSION['user_nom']    = $user['vis_nom'];
                    $_SESSION['user_role']   = $user['vis_role'];

                    if ($user['vis_role'] === 'responsable de secteur') {
                        $this->redirect('/admin');
                    } else {
                        $this->redirect('/dashboard');
                    }
                } else {
                    $erreur = "Identifiant ou mot de passe incorrect.";
                }
            }
        }

        $this->renderStandalone('auth/login', ['erreur' => $erreur]);
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('/');
    }

    public function forgotPassword(): void
    {
        $message      = null;
        $message_type = 'success';
        $show_form    = true;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['email'])) {
            $email = trim($_POST['email']);
            $model = new Visiteur();
            $user  = $model->findByEmail($email);

            if ($user) {
                try {
                    $token  = bin2hex(random_bytes(32));
                    $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
                    $model->setResetToken($user['vis_matricule'], $token, $expiry);

                    $resetLink = ($_SERVER['HTTPS'] ?? 'off') === 'on' ? 'https' : 'http';
                    $resetLink .= '://' . $_SERVER['HTTP_HOST']
                        . BASE_URL . '/reset-password?token=' . $token;

                    $mail = new PHPMailer(true);
                    $mail->isSMTP();
                    $mail->Host       = $_ENV['MAIL_HOST']  ?? 'ssl0.ovh.net';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = $_ENV['MAIL_USER']  ?? '';
                    $mail->Password   = $_ENV['MAIL_PASS']  ?? '';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = (int) ($_ENV['MAIL_PORT'] ?? 587);
                    $mail->CharSet    = 'UTF-8';

                    $mail->setFrom($_ENV['MAIL_USER'] ?? '', 'GSB Appli-CR');
                    $mail->addAddress($email, $user['vis_prenom'] . ' ' . $user['vis_nom']);

                    $mail->isHTML(true);
                    $mail->Subject = 'Réinitialisation de votre mot de passe GSB';
                    $mail->Body    = "Bonjour,<br><br>Cliquez ici pour réinitialiser votre mot de passe :<br>"
                        . "<a href='{$resetLink}'>{$resetLink}</a><br><br>Ce lien expire dans une heure.<br><br>L'équipe GSB";
                    $mail->AltBody = "Réinitialisation : {$resetLink}";
                    $mail->send();
                } catch (MailerException | \Exception $e) {
                    error_log("Mailer Error: " . $e->getMessage());
                }
            }

            $message   = "Si un compte correspondant à cet e-mail existe, un lien de réinitialisation a été envoyé.";
            $show_form = false;
        }

        $this->renderStandalone('auth/forgot_password', [
            'message'      => $message,
            'message_type' => $message_type,
            'show_form'    => $show_form,
        ]);
    }
}
