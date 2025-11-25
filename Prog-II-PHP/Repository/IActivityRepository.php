<?php
interface IActivityRepository {
    public function create(Activity $activity): void;
    public function update(Activity $activity): void;
    public function delete(int $id): void;
    public function getId(int $id);
    public function getAll(): array;
}

// End of IActivityRepository.php

?>
