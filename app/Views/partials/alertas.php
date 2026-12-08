<?php if (!empty($mensagem)): ?>
    <p style="color: green; font-weight: bold;">
        <?= \App\Core\View::escapar($mensagem) ?>
    </p>
<?php endif; ?>

<?php if (!empty($erros)): ?>
    <ul style="color: red;">
        <?php foreach ($erros as $erro): ?>
            <li><?= \App\Core\View::escapar($erro) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
