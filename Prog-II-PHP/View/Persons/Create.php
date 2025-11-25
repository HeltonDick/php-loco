<?php $title = "Criar pessoa"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="fw-bold mb-3">Nova Pessoa</h2>

        <form action="/Prog-II-PHP/index.php?route=persons/store" method="POST">
            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" name="name" class="form-control" required>
            </div>
    
            <div class="mb-3">
                <label class="form-label">Telefone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Endereço</label>
                <textarea name="addressId" class="form-control" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="/Prog-II-PHP/index.php?route=persons" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
