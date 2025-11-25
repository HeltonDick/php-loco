<?php $title = "Editar instituição"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="fw-bold mb-3">Editar Instituição</h2>

        <form action="/Prog-II-PHP/index.php?route=institutions/update" method="POST">
            <input type="hidden" name="id" value="<?= $institution->getId(); ?>">

            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" name="name" class="form-control" value="<?= $institution->getName(); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descrição</label>
                <textarea name="description" class="form-control" rows="4" required><?= $institution->getDescription(); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Endereço</label>
                <textarea name="address" class="form-control" rows="2" required><?= $institution->getAddress(); ?></textarea>
            </div>

            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="/Prog-II-PHP/index.php?route=institutions" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
