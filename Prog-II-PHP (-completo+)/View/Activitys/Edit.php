<?php $title = "Editar Activity"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="card">
    <div class="card-body">
        <h2 class="fw-bold mb-3">Editar Activity</h2>
        <form action="/Prog-II-PHP/index.php?route=activitys/update" method="POST">
            <input type="hidden" name="id" value="<?= $activity->getId(); ?>">
            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" name="name" class="form-control" value="<?= $activity->getName(); ?>" required>
            </div>
            <button class="btn btn-success">Salvar</button>
            <a href="/Prog-II-PHP/index.php?route=activitys" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
