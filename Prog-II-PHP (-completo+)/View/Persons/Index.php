<?php $title = "Lista de Persons"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Persons</h2>
    <a href="/Prog-II-PHP/index.php?route=persons/create" class="btn btn-primary">Nova Person</a>
</div>

<table class="table table-striped">
    <thead><tr><th>ID</th><th>Resumo</th><th>Ações</th></tr></thead>
    <tbody>
    <?php foreach ($persons as $person): ?>
        <tr>
            <td><?= $person->getId(); ?></td>
            <td><?= method_exists($person, 'getName') ? $person->getName() : $person->getId(); ?></td>
            <td>
                <a href="/Prog-II-PHP/index.php?route=persons/edit&id=<?= $person->getId(); ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="/Prog-II-PHP/index.php?route=persons/delete&id=<?= $person->getId(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirma exclusão?')">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
