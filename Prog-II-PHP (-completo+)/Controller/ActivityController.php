<?php
require_once __DIR__ . "/../Model/Activity.php";

class ActivityController {
    private IActivityRepository $repository;
    public function __construct(IActivityRepository $repository) { $this->repository = $repository; }

    public function index() {
        $activitys = $this->repository->getAll();
        require __DIR__ . "/../View/Activitys/Index.php";
    }

    public function create() {
        require __DIR__ . "/../View/Activitys/Create.php";
    }

    public function store() {
        // implement per-entity in real app; basic placeholder:
        header('Location: /Prog-II-PHP/index.php?route=activitys');
        exit;
    }

    public function edit($id) {
        if (!$id) { header('Location: /Prog-II-PHP/index.php?route=activitys'); exit; }
        $activity = $this->repository->getId((int)$id);
        require __DIR__ . "/../View/Activitys/Edit.php";
    }

    public function update() {
        header('Location: /Prog-II-PHP/index.php?route=activitys');
        exit;
    }

    public function delete($id) {
        if (!$id) { header('Location: /Prog-II-PHP/index.php?route=activitys'); exit; }
        $this->repository->delete((int)$id);
        header('Location: /Prog-II-PHP/index.php?route=activitys');
        exit;
    }
}
?>
