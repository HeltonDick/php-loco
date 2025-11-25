<?php

class ActivityController
{
    private IActivityRepository $repository;

    public function __construct(IActivityRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(): void
    {
        $activities = $this->repository->getAll();
        require __DIR__ . "/../View/Activities/Index.php";
    }

    public function create(): void
    {
        require __DIR__ . "/../View/Activities/Create.php";
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '' || $description === '') {
            header('Location: /Prog-II-PHP/index.php?route=activities/create');
            exit;
        }

        $activity = new Activity(null, $name, $description);
        $this->repository->create($activity);

        header('Location: /Prog-II-PHP/index.php?route=activities');
        exit;
    }

    public function edit($id): void
    {
        if (!$id) {
            header('Location: /Prog-II-PHP/index.php?route=activities');
            exit;
        }

        $activity = $this->repository->getId((int)$id);

        if (!$activity) {
            header('Location: /Prog-II-PHP/index.php?route=activities');
            exit;
        }

        require __DIR__ . "/../View/Activities/Edit.php";
    }

    public function update(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($id <= 0 || $name === '' || $description === '') {
            header('Location: /Prog-II-PHP/index.php?route=activities');
            exit;
        }

        $activity = new Activity($id, $name, $description);
        $this->repository->update($activity);

        header('Location: /Prog-II-PHP/index.php?route=activities');
        exit;
    }

    public function delete($id): void
    {
        if (!$id) {
            header('Location: /Prog-II-PHP/index.php?route=activities');
            exit;
        }

        $this->repository->delete((int)$id);

        header('Location: /Prog-II-PHP/index.php?route=activities');
        exit;
    }
}

?>
