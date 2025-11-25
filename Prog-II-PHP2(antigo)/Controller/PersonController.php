<?php

class PersonController
{
    private IPersonRepository $repository;

    public function __construct(IPersonRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(): void
    {
        $persons = $this->repository->getAll();
        require "Views/Person/index.php";
    }

    public function show(int $id): void
    {
        $person = $this->repository->getId($id);
        require "Views/Person/show.php";
    }

    public function store(string $name, ?string $email, ?string $phone, ?DateTimeImmutable $dob, string $cpf): void
    {
        $person = new Person(0, $name, $email, $phone, $dob, $cpf);

        $this->repository->create($person);
        header("Location: /person");
        exit;
    }

    public function update(int $id, string $name, ?string $email, ?string $phone, ?DateTimeImmutable $dob, string $cpf): void
    {
        $person = new Person($id, $name, $email, $phone, $dob, $cpf);

        $this->repository->update($person);
        header("Location: /person");
        exit;
    }

    public function delete(int $id): void
    {
        $this->repository->delete($id);
        header("Location: /person");
        exit;
    }
}

?>
