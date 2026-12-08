<?php 
declare(strict_types=1);

namespace App\Models;

use PDO;

class Chamado extends BaseModel{
    protected string $tabela = 'chamados';

    // Busca todos os chamados
    public function listarTodos(): array{
        $sql = "SELECT c.id, c.titulo, c.descricao, c.prioridade, c.status, c.criado_em,
                       t.nome AS tecnico_nome
                FROM chamados AS c
                LEFT JOIN tecnicos AS t ON c.tecnico_id = t.id
                ORDER BY c.id DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // Busca chamados por status, mantendo a consulta protegida com parâmetro.
    public function listarPorStatus(?string $status = null): array
    {
        $sql = "SELECT c.id, c.titulo, c.descricao, c.prioridade, c.status, c.criado_em,
                       t.nome AS tecnico_nome
                FROM chamados AS c
                LEFT JOIN tecnicos AS t ON c.tecnico_id = t.id";

        if ($status !== null) {
            $sql .= " WHERE c.status = :status";
        }

        $sql .= " ORDER BY c.id DESC";
        $stmt = $this->pdo->prepare($sql);

        if ($status !== null) {
            $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Criar chamado
    public function criar(string $titulo, string $descricao, string $prioridade = 'Media'): bool{
        $sql = "INSERT INTO chamados(titulo, descricao, prioridade)
                VALUES (:titulo, :descricao, :prioridade)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindParam(':prioridade', $prioridade, PDO::PARAM_STR);

        return $stmt->execute();
    }

    // Atualizar chamado
    public function atualizar(
        int $id,
        string $titulo,
        string $descricao,
        string $prioridade,
        string $status
    ): bool{
        $sql = "UPDATE chamados
                SET titulo = :titulo,
                    descricao = :descricao,
                    prioridade = :prioridade,
                    status = :status
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindParam(':prioridade', $prioridade, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);

        return $stmt->execute();
    }
}
?>
