<?php $title = "Relação Instituição x Address"; ?>
<?php require __DIR__ . "/../Inx/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Relação: Instituições e Endereços</h2>

</div>

<table class="table table-striped table-hover shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Instituição</th>
            <th>Descrição</th>
            <th>Rua</th>
            <th>Bairro</th>
            <th>Número</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($institutions as $i): ?>
        <tr>
            <td><?= $i["institution_id"] ?></td>
            <td><?= $i["institution_name"] ?></td>
            <td><?= $i["institution_description"] ?></td>
            <td><?= $i["street"] ?></td>
            <td><?= $i["neighborhood"] ?></td>
            <td><?= $i["number"] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . "/../Inx/footer.php"; ?>
