<?php $title = "Lista de Endereços"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Endereços</h2>
    <a href="/Prog-II-PHP/index.php?route=addresses/create" class="btn btn-primary">Novo Endereço</a>
</div>

<table class="table table-striped table-hover shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Rua</th>
            <th>Bairro</th>
            <th>Número</th>
            <th>Editar</th>
            <th>Excluir</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($addresses as $address): ?>
        <tr>
            <td><?= $address->getId(); ?></td>
            <td><?= $address->getStreet(); ?></td>
            <td><?= $address->getNeighborhood(); ?></td>
            <td><?= $address->getNumber(); ?></td>
            <td class="d-flex gap-2">
                <a href="/Prog-II-PHP/index.php?route=addresses/edit&id=<?= $address->getId(); ?>" class="btn btn-sm btn-warning">Editar</a>
            </td>
            <td class="d-flex gap-2">
                <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $address->getId(); ?>)">Excluir</button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
function confirmDelete(id) {
    if (confirm("Deseja realmente apagar este endereço?")) {
        window.location.href = "/Prog-II-PHP/index.php?route=addresses/delete&id=" + id;
    }
}
</script>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
