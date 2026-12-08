<?php
use App\Core\View;
?>

<h2>Lista de Chamados</h2>

<?php View::partial('alertas', ['mensagem' => $mensagem ?? null, 'erros' => $erros ?? []]); ?>

<p><a href="?url=chamado/criar">➕ Novo Chamado</a></p>

<h3>Filtrar por status</h3>
<nav>
    <a href="?url=chamado/index">Todos</a> |
    <a href="?url=chamado/index&status=Aberto">Abertos</a> |
    <a href="?url=chamado/index&status=Em%20Andamento">Em Andamento</a> |
    <a href="?url=chamado/index&status=Concluido">Concluídos</a>
</nav>

<?php if (empty($chamados)): ?>
    <p>Nenhum chamado encontrado para esse filtro.</p>
<?php else: ?>
    <ul>
        <?php foreach ($chamados as $c): ?>
            <li>
                <strong>
                    #<?= (int) $c['id'] ?> -
                    <?= View::escapar($c['titulo']) ?>
                </strong>

                [<?= View::escapar($c['descricao']) ?> |
                <?= View::escapar($c['status']) ?> |
                Prioridade: <?= View::escapar($c['prioridade']) ?>]

                <?php if (!empty($c['tecnico_nome'])): ?>
                    | Técnico: <?= View::escapar($c['tecnico_nome']) ?>
                <?php endif; ?>

                <a href="?url=chamado/editar/<?= (int) $c['id'] ?>">✏️ Editar</a>

                <form action="?url=chamado/excluir" method="POST" style="display: inline;"
                      onsubmit="return confirm('Tem certeza que deseja excluir este chamado?');">
                    <?= View::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                    <button type="submit">🗑️ Excluir</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
