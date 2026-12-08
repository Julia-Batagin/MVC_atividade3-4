<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;

abstract class BaseController
{
    protected function render(string $view, array $dados = []): void
    {
        View::render($view, $dados);
    }

    protected function validarCsrf(): void
    {
        $tokenSessao = $_SESSION['csrf_token'] ?? '';
        $tokenFormulario = $_POST['csrf_token'] ?? '';

        if (
            !is_string($tokenSessao) ||
            !is_string($tokenFormulario) ||
            $tokenSessao === '' ||
            !hash_equals($tokenSessao, $tokenFormulario)
        ) {
            http_response_code(403);
            exit('403 Forbidden - Token de segurança inválido. Atualize a página e tente novamente.');
        }
    }

    protected function redirect(string $url): void
    {
        header("Location: {$url}", true, 303);
        exit;
    }

    protected function jsonResponse(array $dados, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}
