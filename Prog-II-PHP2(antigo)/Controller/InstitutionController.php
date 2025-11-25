<?php

class InstitutionController
{
    private IInstitutionRepository $repository;

    public function __construct(IInstitutionRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(): void
    {
        $institutions = $this->repository->getAll();
        require "Views/Institution/index.php";
    }

    public function show(int $id): void
    {
        $institution = $this->repository->getId($id);
        require "Views/Institution/show.php";
    }

    public function store(string $name, string $description, Address $address): void
    {
        $institution = new Institution(0, $name, $description, $address);
        $this->repository->create($institution);

        header("Location: /institution");
        exit;
    }

    public function update(int $id, string $name, string $description, Address $address): void
    {
        $institution = new Institution($id, $name, $description, $address);
        $this->repository->update($institution);

        header("Location: /institution");
        exit;
    }

    public function delete(int $id): void
    {
        $this->repository->delete($id);

        header("Location: /institution");
        exit;
    }
}

?>
