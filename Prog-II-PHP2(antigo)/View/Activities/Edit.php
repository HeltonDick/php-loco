<?php $title = "Editar atividade"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="fw-bold mb-3">Editar Atividade</h2>

        <form action="/Prog-II-PHP/index.php?route=activities/update" method="POST">
            <input type="hidden" name="id" value="<?= $activity->getId(); ?>">

            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" name="name" class="form-control"
                       value="<?= $activity->getName(); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descrição</label>
                <textarea name="description" class="form-control" rows="4" required><?= $activity->getDescription(); ?></textarea>
            </div>

            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="/Prog-II-PHP/index.php?route=activities" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
