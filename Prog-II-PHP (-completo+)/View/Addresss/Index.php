<?php $title = "Lista de Addresss"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Addresss</h2>
    <a href="/Prog-II-PHP/index.php?route=addresss/create" class="btn btn-primary">Nova Address</a>
</div>

<table class="table table-striped">
    <thead><tr><th>ID</th><th>Resumo</th><th>Ações</th></tr></thead>
    <tbody>
    <?php foreach ($addresss as $address): ?>
        <tr>
            <td><?= $address->getId(); ?></td>
            <td><?= method_exists($address, 'getName') ? $address->getName() : $address->getId(); ?></td>
            <td>
                <a href="/Prog-II-PHP/index.php?route=addresss/edit&id=<?= $address->getId(); ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="/Prog-II-PHP/index.php?route=addresss/delete&id=<?= $address->getId(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirma exclusão?')">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
