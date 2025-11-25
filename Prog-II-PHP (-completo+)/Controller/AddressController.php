<?php
require_once __DIR__ . "/../Model/Address.php";

class AddressController {
    private IAddressRepository $repository;
    public function __construct(IAddressRepository $repository) { $this->repository = $repository; }

    public function index() {
        $addresss = $this->repository->getAll();
        require __DIR__ . "/../View/Addresss/Index.php";
    }

    public function create() {
        require __DIR__ . "/../View/Addresss/Create.php";
    }

    public function store() {
        // implement per-entity in real app; basic placeholder:
        header('Location: /Prog-II-PHP/index.php?route=addresss');
        exit;
    }

    public function edit($id) {
        if (!$id) { header('Location: /Prog-II-PHP/index.php?route=addresss'); exit; }
        $address = $this->repository->getId((int)$id);
        require __DIR__ . "/../View/Addresss/Edit.php";
    }

    public function update() {
        header('Location: /Prog-II-PHP/index.php?route=addresss');
        exit;
    }

    public function delete($id) {
        if (!$id) { header('Location: /Prog-II-PHP/index.php?route=addresss'); exit; }
        $this->repository->delete((int)$id);
        header('Location: /Prog-II-PHP/index.php?route=addresss');
        exit;
    }
}
?>
