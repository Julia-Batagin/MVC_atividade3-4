<?php 
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Tecnico;

class TecnicoController{

public function index(): void {
    echo "<h2>LogiTech Sistemas - Listagem de Técnicos</h2>";
    echo "<p>Rota padrão adicionada com sucesso.</p>";
}

public function perfil(string $id = '0'): void{
    echo "<h2>Detalhes do técnico #{$id}</h2>";
}

public function listar(): void{
    $tecnicoModel = new Tecnico();
    $lista = $tecnicoModel->listarTodos();

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}

public function listarativo(string $ativo = 'true'): void{
    $tecnicoModel = new Tecnico();
    $lista = $tecnicoModel->listarAtivos($ativo);

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
}
?>
