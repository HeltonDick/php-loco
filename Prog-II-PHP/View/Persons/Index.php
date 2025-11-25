<?php $title = "Lista de Pessoas"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Pessoas</h2>
    <a href="/Prog-II-PHP/index.php?route=persons/create" class="btn btn-primary">Nova Pessoa</a>
</div>

<table class="table table-striped table-hover shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Telefone</th>
            <th>Endereço</th>
            <th>Editar</th>
            <th>Excluir</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($persons as $person): ?>
        <tr>
            <td><?= $person->getId(); ?></td>
            <td><?= $person->getName(); ?></td>
            <td><?= $person->getPhone(); ?></td>
            <td><?= $person->getAddressId(); ?></td>
            <td class="d-flex gap-2">
                <a href="/Prog-II-PHP/index.php?route=persons/edit&id=<?= $person->getId(); ?>" class="btn btn-sm btn-warning">Editar</a>
            </td
            </td>
            <td class="d-flex gap-2">
                <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $person->getId(); ?>)">Excluir</button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
function confirmDelete(id) {
    if (confirm("Deseja realmente apagar esta pessoa?")) {
        window.location.href = "/Prog-II-PHP/index.php?route=persons/delete&id=" + id;
    }
}
</script>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
