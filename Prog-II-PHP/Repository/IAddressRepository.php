<?php
interface IAddressRepository {
    public function create(Address $address): void;
    public function update(Address $address): void;
    public function delete(int $id): void;
    public function getId(int $id);
    public function getAll(): array;
}

// End of IAddressRepository.php

?>
