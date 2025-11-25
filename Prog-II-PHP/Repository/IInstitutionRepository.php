<?php
interface IInstitutionRepository {
    public function create(Institution $institution): void;
    public function update(Institution $institution): void;
    public function delete(int $id): void;
    public function getId(int $id);
    public function getAll(): array;

    public function getAllWithAddress(): array;
}

// End of IInstitutionRepository.php

?>