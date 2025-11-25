<?php
require_once __DIR__ . "/../Model/Institution.php";

class InstitutionController {
    private IInstitutionRepository $repository;
    public function __construct(IInstitutionRepository $repository) { $this->repository = $repository; }

    public function index() {
        $institutions = $this->repository->getAll();
        require __DIR__ . "/../View/Institutions/Index.php";
    }

    public function create() {
        require __DIR__ . "/../View/Institutions/Create.php";
    }

    public function store() {
        // implement per-entity in real app; basic placeholder:
        header('Location: /Prog-II-PHP/index.php?route=institutions');
        exit;
    }

    public function edit($id) {
        if (!$id) { header('Location: /Prog-II-PHP/index.php?route=institutions'); exit; }
        $institution = $this->repository->getId((int)$id);
        require __DIR__ . "/../View/Institutions/Edit.php";
    }

    public function update() {
        header('Location: /Prog-II-PHP/index.php?route=institutions');
        exit;
    }

    public function delete($id) {
        if (!$id) { header('Location: /Prog-II-PHP/index.php?route=institutions'); exit; }
        $this->repository->delete((int)$id);
        header('Location: /Prog-II-PHP/index.php?route=institutions');
        exit;
    }
}
?>
