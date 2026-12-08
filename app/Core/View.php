<?php
declare(strict_types=1);

namespace App\Core;

class View
{
    public static function render(string $view, array $dados = []): void
    {
        $caminhoView = __DIR__ . '/../Views/' . $view . '.php';

        if (!file_exists($caminhoView)) {
            http_response_code(404);
            exit('View não encontrada.');
        }

        extract($dados, EXTR_SKIP);
        ob_start();
        require $caminhoView;
        $conteudo = ob_get_clean();

        require __DIR__ . '/../Views/layouts/base.php';
    }

    public static function partial(string $partial, array $dados = []): void
    {
        $caminho = __DIR__ . '/../Views/partials/' . $partial . '.php';

        if (!file_exists($caminho)) {
            return;
        }

        extract($dados, EXTR_SKIP);
        require $caminho;
    }

    public static function escapar(mixed $valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }

    public static function csrfField(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return '<input type="hidden" name="csrf_token" value="' .
            self::escapar($_SESSION['csrf_token']) . '">';
    }
}
