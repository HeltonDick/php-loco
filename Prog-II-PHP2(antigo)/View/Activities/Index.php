<?php $title = "Lista de Atividades"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>


<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Atividades</h2>
    <a href="/Prog-II-PHP/View/Activities/Create.php" class="btn btn-primary">Nova Atividade</a>
</div>


<table class="table table-striped table-hover shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th style="width: 20%;">Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($activities as $activity): ?>
        <tr>
            <td><?= $activity->getId(); ?></td>
            <td><?= $activity->getName(); ?></td>
            <td><?= $activity->getDescription(); ?></td>
            <td class="d-flex gap-2">
                <a href="/Prog-II-PHP/index.php?route=activities/edit&id=<?= $activity->getId(); ?>" class="btn btn-sm btn-warning">Editar</a>
                <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $activity->getId(); ?>)">
                    Excluir
                </button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
function confirmDelete(id) {
    if (confirm("Deseja realmente apagar esta atividade?")) {
        window.location.href = "/Prog-II-PHP/View/Activities/Delete.php?id=" + id;
    }
}
</script>


<?php require __DIR__ . "/../Inx/footer.php"; ?>