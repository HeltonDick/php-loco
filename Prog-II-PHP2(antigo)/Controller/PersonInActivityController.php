<?php

class PersonInActivityController
{
    private IPersonInActivityRepository $repository;

    public function __construct(IPersonInActivityRepository $repository)
    {
        $this->repository = $repository;
    }

    // LIST ALL
    public function index(): void
    {
        $personInActivities = $this->repository->getAll();
        require "Views/PersonInActivity/index.php";
    }

    // SHOW BY ID
    public function show(int $id): void
    {
        $personInActivity = $this->repository->getId($id);
        require "Views/PersonInActivity/show.php";
    }

    // CREATE
    public function store(
        int $id,
        string $startTime,
        string $date,
        Address $address,
        Activity $activity,
        ?string $endTime = null
    ): void 
    {
        $pia = new PersonInActivity(
            $id,
            new DateTimeImmutable($startTime),
            new DateTimeImmutable($date),
            $address,
            $activity,
            $endTime ? new DateTimeImmutable($endTime) : null
        );

        $this->repository->create($pia);

        header("Location: /person-in-activity");
        exit;
    }

    // UPDATE
    public function update(
        int $id,
        string $startTime,
        string $date,
        Address $address,
        Activity $activity,
        ?string $endTime = null
    ): void 
    {
        $pia = new PersonInActivity(
            $id,
            new DateTimeImmutable($startTime),
            new DateTimeImmutable($date),
            $address,
            $activity,
            $endTime ? new DateTimeImmutable($endTime) : null
        );

        $this->repository->update($pia);

        header("Location: /person-in-activity");
        exit;
    }

    // DELETE
    public function delete(int $id): void
    {
        $this->repository->delete($id);
        header("Location: /person-in-activity");
        exit;
    }
}
