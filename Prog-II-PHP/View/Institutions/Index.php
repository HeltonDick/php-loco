<?php $title = "Lista de Instituições"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Instituições</h2>
    <a href="/Prog-II-PHP/index.php?route=institutions/create" class="btn btn-primary">Nova Instituição</a>
</div>

<table class="table table-striped table-hover shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Endereço</th>
            <th>Editar</th>
            <th>Excluir</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($institutions as $institution): ?>
        <tr>
            <td><?= $institution->getId(); ?></td>
            <td><?= $institution->getName(); ?></td>
            <td><?= $institution->getDescription(); ?></td>
            <td><?= $institution->getAddress(); ?></td>
            <td class="d-flex gap-2">
                <a href="/Prog-II-PHP/index.php?route=institutions/edit&id=<?= $institution->getId(); ?>" class="btn btn-sm btn-warning">Editar</a>
            </td>
            <td class="d-flex gap-2">
                <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $institution->getId(); ?>)">Excluir</button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
function confirmDelete(id) {
    if (confirm("Deseja realmente apagar esta instituição?")) {
        window.location.href = "/Prog-II-PHP/index.php?route=institutions/delete&id=" + id;
    }
}
</script>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
