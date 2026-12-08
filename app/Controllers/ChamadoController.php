<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;

class ChamadoController extends BaseController
{
    private Chamado $chamadoModel;

    public function __construct()
    {
        $this->chamadoModel = new Chamado();
    }

    public function index(): void
    {
        $status = isset($_GET['status']) ? trim((string) $_GET['status']) : null;
        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];

        if ($status !== null && !in_array($status, $statusPermitidos, true)) {
            $status = null;
        }

        $chamados = $this->chamadoModel->listarPorStatus($status);

        $mensagem = $_SESSION['flash_mensagem'] ?? null;
        unset($_SESSION['flash_mensagem']);

        $this->render('chamados/listar', [
            'chamados' => $chamados,
            'mensagem' => $mensagem,
            'erros' => [],
            'statusSelecionado' => $status
        ]);
    }

    public function listar(): void
    {
        $this->apiListar();
    }

    public function apiListar(): void
    {
        $chamados = $this->chamadoModel->listarTodos();
        $this->jsonResponse($chamados, 200);
    }

    public function criar(): void
    {
        $erros = $_SESSION['flash_erros'] ?? [];
        $dadosAntigos = $_SESSION['flash_old'] ?? [];
        $mensagem = $_SESSION['flash_mensagem'] ?? null;
        unset($_SESSION['flash_erros'], $_SESSION['flash_old'], $_SESSION['flash_mensagem']);

        $this->render('chamados/criar', [
            'erros' => $erros,
            'dadosAntigos' => $dadosAntigos,
            'mensagem' => $mensagem
        ]);
    }

    public function salvar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }
 
        $this->validarCsrf();

        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);

        if (!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $_SESSION['flash_old'] = [
                'titulo' => $titulo,
                'descricao' => $descricao,
                'prioridade' => $prioridade
            ];

            $this->redirect('?url=chamado/criar');
        }

        $sucesso = $this->chamadoModel->criar($titulo, $descricao, $prioridade);

        $_SESSION['flash_mensagem'] = $sucesso
            ? 'Chamado técnico aberto com sucesso!'
            : 'Erro interno ao registrar chamado.';

        $this->redirect('?url=chamado/index');
    }

    public function editar(string $id = '0'): void
    {
        $id = (int) $id;
        $chamado = $this->chamadoModel->buscarPorId($id);

        if ($chamado === null) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado';
            $this->redirect('?url=chamado/index');
        }

        $erros = $_SESSION['flash_erros'] ?? [];
        $dadosAntigos = $_SESSION['flash_old'] ?? $chamado;
        $mensagem = $_SESSION['flash_mensagem'] ?? null;
        unset($_SESSION['flash_erros'], $_SESSION['flash_old'], $_SESSION['flash_mensagem']);

        $this->render('chamados/editar', [
            'chamado' => $chamado,
            'erros' => $erros,
            'dadosAntigos' => $dadosAntigos,
            'mensagem' => $mensagem
        ]);
    }

    public function atualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }
 
        $this->validarCsrf();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? ''));
        $status = trim((string) ($_POST['status'] ?? ''));

        if ($id === false || $id === null || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID de chamado inválido.';
            $this->redirect('?url=chamado/index');
        }

        $chamadoAtual = $this->chamadoModel->buscarPorId((int) $id);

        if ($chamadoAtual === null) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado';
            $this->redirect('?url=chamado/index');
        }

        if ($chamadoAtual['status'] === 'Concluido') {
            $_SESSION['flash_mensagem'] = 'Chamados concluídos não podem ser alterados.';
            $this->redirect('?url=chamado/index');
        }

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade, $status);

        if (!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $_SESSION['flash_old'] = [
                'id' => $id,
                'titulo' => $titulo,
                'descricao' => $descricao,
                'prioridade' => $prioridade,
                'status' => $status
            ];

            $this->redirect('?url=chamado/editar/' . $id);
        }

        $sucesso = $this->chamadoModel->atualizar(
            (int) $id,
            $titulo,
            $descricao,
            $prioridade,
            $status
        );

        $_SESSION['flash_mensagem'] = $sucesso
            ? 'Chamado atualizado com sucesso!'
            : 'Erro interno ao atualizar chamado.';

        $this->redirect('?url=chamado/index');
    }

    public function excluir(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }
 
        $this->validarCsrf();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID de chamado inválido.';
            $this->redirect('?url=chamado/index');
        }

        $chamadoAtual = $this->chamadoModel->buscarPorId((int) $id);

        if ($chamadoAtual === null) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado';
            $this->redirect('?url=chamado/index');
        }

        if ($chamadoAtual['status'] === 'Concluido') {
            $_SESSION['flash_mensagem'] = 'Chamados concluídos não podem ser excluídos para fins de auditoria.';
            $this->redirect('?url=chamado/index');
        }

        $sucesso = $this->chamadoModel->excluir((int) $id);

        $_SESSION['flash_mensagem'] = $sucesso
            ? "Chamado #{$id} removido com sucesso!"
            : 'Erro ao excluir o chamado.';

        $this->redirect('?url=chamado/index');
    }

    private function validarDadosChamado(
        string $titulo,
        string $descricao,
        string $prioridade,
        ?string $status = null
    ): array {
        $erros = [];
        $prioridadesPermitidas = ['Baixa', 'Media', 'Alta'];
        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];

        if (mb_strlen($titulo) < 5 || mb_strlen($titulo) > 120) {
            $erros[] = 'O título deve conter entre 5 e 120 caracteres.';
        }

        if (mb_strlen($descricao) < 5) {
            $erros[] = 'A descrição deve ser mais detalhada.';
        }

        if (!in_array($prioridade, $prioridadesPermitidas, true)) {
            $erros[] = 'A prioridade selecionada é inválida.';
        }

        if ($status !== null && !in_array($status, $statusPermitidos, true)) {
            $erros[] = 'O status selecionado é inválido.';
        }

        return $erros;
    }

    public function exibir(string $id = '0'): void
    {
        echo "<h2>Detalhes do chamado técnico #{$id}</h2>";
    }
}
