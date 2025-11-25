<?php
class AddressController 
{
    private AddressRepository $addressRepository;

    public function __construct(AddressRepository $addressRepository) 
    {
        $this->addressRepository = $addressRepository;
    }

    public function index(): void {
        $addresses = $this->addressRepository->getAll();
        require __DIR__ . "/../View/Addresses/Index.php";
    }

    public function create(): void {
        require __DIR__ . "/../View/Addresses/Create.php";
    }

    public function store(): void {
        $street = trim($_POST['street'] ?? '');
        $neighborhood = trim($_POST['neighborhood'] ?? '');
        $number = (int)($_POST['number'] ?? 0);

        if ($street === '' || $neighborhood === '' || $number <= 0) {
            header('Location: /Prog-II-PHP/index.php?route=addresses/create');
            exit;
        }

        $address = new Address(null, $street, $neighborhood, $number);
        $this->addressRepository->create($address);

        header('Location: /Prog-II-PHP/index.php?route=addresses');
        exit;
    }

    public function edit($id): void {
        if (!$id) {
            header('Location: /Prog-II-PHP/index.php?route=addresses');
            exit;
        }

        $address = $this->addressRepository->getId((int)$id);

        if (!$address) {
            header('Location: /Prog-II-PHP/index.php?route=addresses');
            exit;
        }

        require __DIR__ . "/../View/Addresses/Edit.php";
    }

    public function update(): void {
        $id = (int)($_POST['id'] ?? 0);
        $street = trim($_POST['street'] ?? '');
        $neighborhood = trim($_POST['neighborhood'] ?? '');
        $number = (int)($_POST['number'] ?? 0);

        if ($id <= 0 || $street === '' || $neighborhood === '' || $number <= 0) {
            header('Location: /Prog-II-PHP/index.php?route=addresses');
            exit;
        }

        $address = new Address($id, $street, $neighborhood, $number);
        $this->addressRepository->update($address);

        header('Location: /Prog-II-PHP/index.php?route=addresses');
        exit;
    }

    public function delete($id): void {
        if (!$id) {
            header('Location: /Prog-II-PHP/index.php?route=addresses');
            exit;
        }

        $this->addressRepository->delete((int)$id);

        header('Location: /Prog-II-PHP/index.php?route=addresses');
        exit;
    }
}
?>