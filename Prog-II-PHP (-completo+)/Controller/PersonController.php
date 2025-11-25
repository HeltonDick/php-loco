<?php
require_once __DIR__ . "/../Model/Person.php";

class PersonController {
    private IPersonRepository $repository;
    public function __construct(IPersonRepository $repository) { $this->repository = $repository; }

    public function index() {
        $persons = $this->repository->getAll();
        require __DIR__ . "/../View/Persons/Index.php";
    }

    public function create() {
        require __DIR__ . "/../View/Persons/Create.php";
    }

    public function store() {
        // implement per-entity in real app; basic placeholder:
        header('Location: /Prog-II-PHP/index.php?route=persons');
        exit;
    }

    public function edit($id) {
        if (!$id) { header('Location: /Prog-II-PHP/index.php?route=persons'); exit; }
        $person = $this->repository->getId((int)$id);
        require __DIR__ . "/../View/Persons/Edit.php";
    }

    public function update() {
        header('Location: /Prog-II-PHP/index.php?route=persons');
        exit;
    }

    public function delete($id) {
        if (!$id) { header('Location: /Prog-II-PHP/index.php?route=persons'); exit; }
        $this->repository->delete((int)$id);
        header('Location: /Prog-II-PHP/index.php?route=persons');
        exit;
    }
}
?>
