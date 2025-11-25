<?php

require_once __DIR__ . "/../Model/Activity.php";

class ActivityController
{
    private IActivityRepository $repository;

    public function __construct(IActivityRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(): void {
        $activities = $this->repository->getAll();
        require __DIR__ . "/../View/Activities/Index.php";
    }

    public function create(): void
    {
        require __DIR__ . "/../View/Activities/Create.php";
    }

    public function store(): void {
        // simples validação mínima
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');


        if ($name === '' || $description === '') {
        // redireciona de volta para o formulário (poderia usar mensagens de erro)
        header('Location: /Prog-II-PHP/View/Activities/Create.php');
        exit;
        }

        $activity = new Activity(null, $name, $description);

        $this->repository->create($activity);

        // redireciona para a lista (index)
        header('Location: /Prog-II-PHP/index.php');
        exit;
    }

    public function delete(int $id): void
    {
        require_once __DIR__ . '/../Model/ActivityModel.php';
        $model = new ActivityModel();

        $model->delete($id);

        header("Location: /Prog-II-PHP/index.php");
        exit;
    }

    public function edit($id)
{
    $activity = $this->repository->getId($id);

    if (!$activity) {
        die("Atividade não encontrada.");
    }

    require __DIR__ . "/../View/Activities/Edit.php";
}

public function update()
{
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];

    $activity = new Activity($id, $name, $description);
    $this->repository->update($activity);

    header("Location: /Prog-II-PHP/index.php?route=activities");
    exit;
}
}

?>
