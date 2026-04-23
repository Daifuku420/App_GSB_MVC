<?php
namespace App\Controllers;

use Core\Controller;

class ErrorController extends Controller
{
    public function notFound(): void
    {
        http_response_code(404);
        $this->renderStandalone('errors/404');
    }

    public function forbidden(): void
    {
        http_response_code(403);
        $this->renderStandalone('errors/403');
    }
}
