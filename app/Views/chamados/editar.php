<?php
use App\Core\View;
?>

<h2>Editar Chamado #<?= (int) $chamado['id'] ?></h2>

<?php View::partial('alertas', ['mensagem' => $mensagem ?? null, 'erros' => $erros ?? []]); ?>

<form action="?url=chamado/atualizar" method="POST">
    <?= View::csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">

    <label for="titulo">Título:</label><br>
    <input
        type="text"
        name="titulo"
        id="titulo"
        value="<?= View::escapar($dadosAntigos['titulo'] ?? $chamado['titulo']) ?>"
        required
    ><br><br>

    <label for="descricao">Descrição:</label><br>
    <textarea name="descricao" id="descricao" required><?= View::escapar($dadosAntigos['descricao'] ?? $chamado['descricao']) ?></textarea><br><br>

    <label for="prioridade">Prioridade:</label><br>
    <?php $prioridadeSelecionada = $dadosAntigos['prioridade'] ?? $chamado['prioridade']; ?>
    <select name="prioridade" id="prioridade">
        <option value="Baixa" <?= $prioridadeSelecionada === 'Baixa' ? 'selected' : '' ?>>Baixa</option>
        <option value="Media" <?= $prioridadeSelecionada === 'Media' ? 'selected' : '' ?>>Media</option>
        <option value="Alta" <?= $prioridadeSelecionada === 'Alta' ? 'selected' : '' ?>>Alta</option>
    </select><br><br>

    <label for="status">Status:</label><br>
    <?php $statusSelecionado = $dadosAntigos['status'] ?? $chamado['status']; ?>
    <select name="status" id="status">
        <option value="Aberto" <?= $statusSelecionado === 'Aberto' ? 'selected' : '' ?>>Aberto</option>
        <option value="Em Andamento" <?= $statusSelecionado === 'Em Andamento' ? 'selected' : '' ?>>Em Andamento</option>
        <option value="Concluido" <?= $statusSelecionado === 'Concluido' ? 'selected' : '' ?>>Concluido</option>
    </select><br><br>

    <button type="submit">Atualizar Chamado</button>
    <a href="?url=chamado/index">Cancelar</a>
</form>
