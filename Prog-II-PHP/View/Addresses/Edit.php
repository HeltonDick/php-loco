<?php $title = "Editar endereço"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="fw-bold mb-3">Editar Endereço</h2>

        <form action="/Prog-II-PHP/index.php?route=addresses/update" method="POST">
            <input type="hidden" name="id" value="<?= $address->getId(); ?>">

            <div class="mb-3">
                <label class="form-label">Rua</label>
                <input type="text" name="street" class="form-control" value="<?= $address->getStreet(); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Bairro</label>
                <textarea name="neighborhood" class="form-control" rows="4" required><?= $address->getNeighborhood(); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Número</label>
                <input type="number" name="number" class="form-control" value="<?= $address->getNumber(); ?>" required>
            </div>

            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="/Prog-II-PHP/index.php?route=addresses" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
