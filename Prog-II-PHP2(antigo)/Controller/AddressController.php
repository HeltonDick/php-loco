<?php

class AddressController
{
    private IAddressRepository $repository;

    public function __construct(IAddressRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(): void
    {
        $addresses = $this->repository->getAll();
        require "Views/Address/index.php";
    }

    public function show(int $id): void
    {
        $address = $this->repository->getId($id);
        require "Views/Address/show.php";
    }

    public function store(string $street, string $neighborhood, int $number): void
    {
        $address = new Address(0, $street, $neighborhood, $number);
        $this->repository->create($address);

        header("Location: /address");
        exit;
    }

    public function update(int $id, string $street, string $neighborhood, int $number): void
    {
        $address = new Address($id, $street, $neighborhood, $number);
        $this->repository->update($address);

        header("Location: /address");
        exit;
    }

    public function delete(int $id): void
    {
        $this->repository->delete($id);

        header("Location: /address");
        exit;
    }
}

?>
