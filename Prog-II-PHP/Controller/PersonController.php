<?php
class PersonController 
{
    private PersonRepository $personRepository;

    public function __construct(PersonRepository $personRepository) 
    {
        $this->personRepository = $personRepository;
    }

    public function index(): void {
        $persons = $this->personRepository->getAll();
        require __DIR__ . "/../View/Persons/Index.php";
    }

    public function create(): void {
        require __DIR__ . "/../View/Persons/Create.php";
    }

    public function store(): void {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $addressId = trim($_POST['addressId'] ?? '');

        if ($name === '' || $phone === '' || $addressId === '') {
            header('Location: /Prog-II-PHP/index.php?route=persons/create');
            exit;
        }

        $person = new Person(null, $name, $phone, (int)$addressId);
        $this->personRepository->create($person);

        header('Location: /Prog-II-PHP/index.php?route=persons');
        exit;
    }

    public function edit($id): void {
        if (!$id) {
            header('Location: /Prog-II-PHP/index.php?route=persons');
            exit;
        }

        $person = $this->personRepository->getId((int)$id);

        if (!$person) {
            header('Location: /Prog-II-PHP/index.php?route=persons');
            exit;
        }

        require __DIR__ . "/../View/Persons/Edit.php";
    }

    public function update(): void {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $addressId = trim($_POST['addressId'] ?? '');

        if ($id <= 0 || $name === '' || $phone === '' || $addressId === '') {
            header('Location: /Prog-II-PHP/index.php?route=persons');
            exit;
        }

        $person = new Person($id, $name, $phone, (int)$addressId);
        $this->personRepository->update($person);

        header('Location: /Prog-II-PHP/index.php?route=persons');
        exit;
    }

    public function delete($id): void {
        if (!$id) {
            header('Location: /Prog-II-PHP/index.php?route=persons');
            exit;
        }

        $this->personRepository->delete((int)$id);

        header('Location: /Prog-II-PHP/index.php?route=persons');
        exit;
    }

    public function relation(): void {
        $persons = $this->personRepository->getAllWithAddress();
    require __DIR__ . "/../View/Persons/Relation.php";
    }
}
?>