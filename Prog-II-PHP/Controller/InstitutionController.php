<?php
class InstitutionController 
{
    private IInstitutionRepository $institutionRepository;

    public function __construct(IInstitutionRepository $institutionRepository)
    {
        $this->institutionRepository = $institutionRepository;
    }

    public function index(): void {
        $institutions = $this->institutionRepository->getAll();
        require __DIR__ . "/../View/Institutions/Index.php";
    }

    public function create(): void {
        require __DIR__ . "/../View/Institutions/Create.php";
    }

    public function store(): void {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $addressId = trim($_POST['addressId'] ?? '');
        
        if ($name === '' || $description === '' || $addressId === '') {
            header('Location: /Prog-II-PHP/index.php?route=institutions/create');
            exit;
        }

        $institution = new Institution(null, $name, $description, (int)$addressId);
        $this->institutionRepository->create($institution);

        header('Location: /Prog-II-PHP/index.php?route=institutions');
        exit;
    }

    public function edit($id): void {
        if (!$id) {
            header('Location: /Prog-II-PHP/index.php?route=institutions');
            exit;
        }

        $institution = $this->institutionRepository->getId((int)$id);

        if (!$institution) {
            header('Location: /Prog-II-PHP/index.php?route=institutions');
            exit;
        }

        require __DIR__ . "/../View/Institutions/Edit.php";
    }

    public function update(): void {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $addressId = trim($_POST['addressId'] ?? '');

        if ($id <= 0 || $name === '' || $description === ' ' || $addressId === '') {
            header('Location: /Prog-II-PHP/index.php?route=institutions');
            exit;
        }

        $institution = new Institution($id, $name, $description, (int)$addressId);
        $this->institutionRepository->update($institution);

        header('Location: /Prog-II-PHP/index.php?route=institutions');
        exit;
    }

    public function delete($id): void {
        if (!$id) {
            header('Location: /Prog-II-PHP/index.php?route=institutions');
            exit;
        }

        $this->institutionRepository->delete((int)$id);

        header('Location: /Prog-II-PHP/index.php?route=institutions');
        exit;
    }

    public function relation(): void {
        $institutions = $this->institutionRepository->getAllWithAddress();
    require __DIR__ . "/../View/Institutions/Relation.php";
    }
}
?>