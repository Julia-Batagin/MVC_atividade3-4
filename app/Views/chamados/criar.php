<?php
use App\Core\View;
?>

<h2>Novo Chamado</h2>

<?php View::partial('alertas', ['mensagem' => $mensagem ?? null, 'erros' => $erros ?? []]); ?>

<form action="?url=chamado/salvar" method="POST">
    <?= View::csrfField() ?>

    <label for="titulo">Título:</label><br>
    <input
        type="text"
        name="titulo"
        id="titulo"
        value="<?= View::escapar($dadosAntigos['titulo'] ?? '') ?>"
        required
    ><br><br>

    <label for="prioridade">Prioridade:</label><br>
    <?php $prioridadeSelecionada = $dadosAntigos['prioridade'] ?? 'Media'; ?>
    <select name="prioridade" id="prioridade">
        <option value="Baixa" <?= $prioridadeSelecionada === 'Baixa' ? 'selected' : '' ?>>Baixa</option>
        <option value="Media" <?= $prioridadeSelecionada === 'Media' ? 'selected' : '' ?>>Media</option>
        <option value="Alta" <?= $prioridadeSelecionada === 'Alta' ? 'selected' : '' ?>>Alta</option>
    </select><br><br>

    <label for="descricao">Descrição:</label><br>
    <textarea name="descricao" id="descricao" required><?= View::escapar($dadosAntigos['descricao'] ?? '') ?></textarea><br><br>

    <button type="submit">Registrar Chamado</button>
    <a href="?url=chamado/index">Cancelar</a>
</form>
