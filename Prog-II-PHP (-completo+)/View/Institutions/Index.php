<?php $title = "Lista de Institutions"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Institutions</h2>
    <a href="/Prog-II-PHP/index.php?route=institutions/create" class="btn btn-primary">Nova Institution</a>
</div>

<table class="table table-striped">
    <thead><tr><th>ID</th><th>Resumo</th><th>Ações</th></tr></thead>
    <tbody>
    <?php foreach ($institutions as $institution): ?>
        <tr>
            <td><?= $institution->getId(); ?></td>
            <td><?= method_exists($institution, 'getName') ? $institution->getName() : $institution->getId(); ?></td>
            <td>
                <a href="/Prog-II-PHP/index.php?route=institutions/edit&id=<?= $institution->getId(); ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="/Prog-II-PHP/index.php?route=institutions/delete&id=<?= $institution->getId(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirma exclusão?')">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
