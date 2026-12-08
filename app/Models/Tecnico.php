<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Tecnico extends BaseModel
{
    protected string $tabela = 'tecnicos';

    // Busca todos os técnicos
    public function listarTodos(): array{
        $sql = "SELECT * FROM {$this->tabela} ORDER BY id ASC";
        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // Busca todos os técnicos ativos
    public function listarAtivos(string $ativo): array
    {
        $valorAtivo = filter_var($ativo, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        if($valorAtivo === null){
            $valorAtivo = true;
        }

        $sql = "SELECT * FROM tecnicos WHERE ativo = :ativo ORDER BY id ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':ativo', $valorAtivo, PDO::PARAM_BOOL);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Criar técnico
    public function criar(string $nome, string $especialidade): bool
    {
        $sql = "INSERT INTO tecnicos(nome, especialidade)
                VALUES (:nome, :especialidade)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindParam(':especialidade', $especialidade, PDO::PARAM_STR);

        return $stmt->execute();
    }

    // Atualizar técnico
    public function atualizar(
        int $id,
        string $nome,
        string $especialidade,
        bool $ativo
    ): bool
    {
        $sql = "UPDATE tecnicos
                SET nome = :nome,
                    especialidade = :especialidade,
                    ativo = :ativo
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindParam(':especialidade', $especialidade, PDO::PARAM_STR);
        $stmt->bindParam(':ativo', $ativo, PDO::PARAM_BOOL);

        return $stmt->execute();
    }

    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM tecnicos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
?>
