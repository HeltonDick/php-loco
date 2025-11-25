<?php
require_once __DIR__ . "/../Model/PersonInActivity.php";

class PersonInActivityController {
    private IPersonInActivityRepository $repository;
    public function __construct(IPersonInActivityRepository $repository) { $this->repository = $repository; }

    public function index() {
        $personinactivitys = $this->repository->getAll();
        require __DIR__ . "/../View/PersonInActivitys/Index.php";
    }

    public function create() {
        require __DIR__ . "/../View/PersonInActivitys/Create.php";
    }

    public function store() {
        // implement per-entity in real app; basic placeholder:
        header('Location: /Prog-II-PHP/index.php?route=personinactivitys');
        exit;
    }

    public function edit($id) {
        if (!$id) { header('Location: /Prog-II-PHP/index.php?route=personinactivitys'); exit; }
        $personinactivity = $this->repository->getId((int)$id);
        require __DIR__ . "/../View/PersonInActivitys/Edit.php";
    }

    public function update() {
        header('Location: /Prog-II-PHP/index.php?route=personinactivitys');
        exit;
    }

    public function delete($id) {
        if (!$id) { header('Location: /Prog-II-PHP/index.php?route=personinactivitys'); exit; }
        $this->repository->delete((int)$id);
        header('Location: /Prog-II-PHP/index.php?route=personinactivitys');
        exit;
    }
}
?>
