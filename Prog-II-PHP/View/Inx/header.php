<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? "Sistema de Atividades" ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="shortcut icon" href="/Prog-II-PHP/View/img/volunteering_icon.png" type="image/x-icon">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a href="/" class="navbar-brand fw-bold">Controle de atividades Voluntarias</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="/Prog-II-PHP/index.php?route=activities" class="nav-link">Atividades</a>
                </li>
                <li class="nav-item">
                    <a href="/Prog-II-PHP/index.php?route=institutions" class="nav-link">Instituições</a>
                </li>
                <li class="nav-item">
                    <a href="/Prog-II-PHP/index.php?route=persons" class="nav-link">Pessoas</a>
                </li>
                <li class="nav-item">
                    <a href="/Prog-II-PHP/index.php?route=addresses" class="nav-link">Endereço</a>
                </li>
                <li class="nav-item">
                    <a href="/Prog-II-PHP/index.php?route=persons/relation" class="nav-link">Onde Morão</a>
                </li>
                <li class="nav-item">
                    <a href="/Prog-II-PHP/index.php?route=institutions/relation" class="nav-link">Onde Estão</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
