<?php $title = "Lista de Activitys"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Activitys</h2>
    <a href="/Prog-II-PHP/index.php?route=activitys/create" class="btn btn-primary">Nova Activity</a>
</div>

<table class="table table-striped">
    <thead><tr><th>ID</th><th>Resumo</th><th>Ações</th></tr></thead>
    <tbody>
    <?php foreach ($activitys as $activity): ?>
        <tr>
            <td><?= $activity->getId(); ?></td>
            <td><?= method_exists($activity, 'getName') ? $activity->getName() : $activity->getId(); ?></td>
            <td>
                <a href="/Prog-II-PHP/index.php?route=activitys/edit&id=<?= $activity->getId(); ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="/Prog-II-PHP/index.php?route=activitys/delete&id=<?= $activity->getId(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirma exclusão?')">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
