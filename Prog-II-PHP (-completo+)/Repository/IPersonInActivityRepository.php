<?php
interface IPersonInActivityRepository {
    public function create(PersonInActivity $personinactivity): void;
    public function update(PersonInActivity $personinactivity): void;
    public function delete(int $id): void;
    public function getId(int $id);
    public function getAll(): array;
}
?>
