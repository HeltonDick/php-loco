<?php
interface IPersonRepository {
    public function create(Person $person): void;
    public function update(Person $person): void;
    public function delete(int $id): void;
    public function getId(int $id);
    public function getAll(): array;
}

// End of IPersonRepository.php

?>
