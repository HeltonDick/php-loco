<?php

interface IPersonInActivityRepository {
    public function create(PersonInActivity $personInActivity): void;
    public function update(PersonInActivity $personInActivity): void;
    public function delete(int $id): void;
    public function getId(int $id);
    public function getAll(): array;
}

