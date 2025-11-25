<?php $title = "Lista de PersonInActivitys"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">PersonInActivitys</h2>
    <a href="/Prog-II-PHP/index.php?route=personinactivitys/create" class="btn btn-primary">Nova PersonInActivity</a>
</div>

<table class="table table-striped">
    <thead><tr><th>ID</th><th>Resumo</th><th>Ações</th></tr></thead>
    <tbody>
    <?php foreach ($personinactivitys as $personinactivity): ?>
        <tr>
            <td><?= $personinactivity->getId(); ?></td>
            <td><?= method_exists($personinactivity, 'getName') ? $personinactivity->getName() : $personinactivity->getId(); ?></td>
            <td>
                <a href="/Prog-II-PHP/index.php?route=personinactivitys/edit&id=<?= $personinactivity->getId(); ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="/Prog-II-PHP/index.php?route=personinactivitys/delete&id=<?= $personinactivity->getId(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirma exclusão?')">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
