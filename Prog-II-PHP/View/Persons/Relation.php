<?php $title = "Relação Person x Address"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Relação: Pessoas e Endereços</h2>
</div>

<table class="table table-striped table-hover shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Pessoa</th>
            <th>Telefone</th>
            <th>Rua</th>
            <th>Bairro</th>
            <th>Número</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($persons as $p): ?>
        <tr>
            <td><?= $p["person_id"] ?></td>
            <td><?= $p["person_name"] ?></td>
            <td><?= $p["person_phone"] ?></td>
            <td><?= $p["street"] ?></td>
            <td><?= $p["neighborhood"] ?></td>
            <td><?= $p["number"] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
