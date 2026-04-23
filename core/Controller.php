<?php
namespace Core;

abstract class Controller
{
    protected function render(string $view, array $data = [], string $activePage = '', string $pageTitle = 'GSB Appli-CR'): void
    {
        $commonData = [
            'user_id'     => $_SESSION['user_id']     ?? null,
            'user_prenom' => $_SESSION['user_prenom'] ?? '',
            'user_nom'    => $_SESSION['user_nom']    ?? '',
            'user_role'   => $_SESSION['user_role']   ?? '',
            'is_admin'    => in_array($_SESSION['user_role'] ?? '', ['délégué régional', 'responsable de secteur']),
            'active_page' => $activePage,
            'page_title'  => $pageTitle,
        ];

        $allData = array_merge($commonData, $data);
        extract($allData, EXTR_OVERWRITE);

        $viewPath = ROOT_PATH . '/app/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            throw new \RuntimeException("Vue introuvable : {$view}");
        }

        require ROOT_PATH . '/app/views/layouts/header.php';
        require $viewPath;
        require ROOT_PATH . '/app/views/layouts/footer.php';
    }
    protected function renderStandalone(string $view, array $data = []): void
    {
        extract($data, EXTR_OVERWRITE);

        $viewPath = ROOT_PATH . '/app/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            throw new \RuntimeException("Vue introuvable : {$view}");
        }

        require $viewPath;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit();
    }

    protected function requireAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/');
        }
    }

    protected function requireRole(string ...$roles): void
    {
        $this->requireAuth();
        if (!in_array($_SESSION['user_role'] ?? '', $roles, true)) {
            http_response_code(403);
            $err = new \App\Controllers\ErrorController();
            $err->forbidden();
            exit();
        }
    }

    protected function sessionUser(): array
    {
        return [
            'id'       => $_SESSION['user_id']     ?? null,
            'prenom'   => $_SESSION['user_prenom'] ?? '',
            'nom'      => $_SESSION['user_nom']    ?? '',
            'role'     => $_SESSION['user_role']   ?? '',
            'is_admin' => in_array($_SESSION['user_role'] ?? '', ['délégué régional', 'responsable de secteur']),
        ];
    }
}
