<?php

class PersonInActivityRepository implements IPersonInActivityRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    // CREATE
    public function create(PersonInActivity $pia): void
    {
        $sql = "INSERT INTO person_in_activity 
                (start_time, end_time, date, address_id, activity_id)
                VALUES (:start_time, :end_time, :date, :address_id, :activity_id)";

        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":start_time", $pia->getStartTimeFormatted());
        $stmt->bindValue(":end_time", $pia->getEndTimeFormatted());
        $stmt->bindValue(":date", $pia->getDateFormatted());
        $stmt->bindValue(":address_id", $pia->getAddress()->getId());
        $stmt->bindValue(":activity_id", $pia->getActivity()->getId());

        $stmt->execute();
    }

    // UPDATE
    public function update(PersonInActivity $pia): void
    {
        $sql = "UPDATE person_in_activity
                SET start_time = :start_time, 
                    end_time = :end_time,
                    date = :date,
                    address_id = :address_id,
                    activity_id = :activity_id
                WHERE id = :id";

        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":start_time", $pia->getStartTimeFormatted());
        $stmt->bindValue(":end_time", $pia->getEndTimeFormatted());
        $stmt->bindValue(":date", $pia->getDateFormatted());
        $stmt->bindValue(":address_id", $pia->getAddress()->getId());
        $stmt->bindValue(":activity_id", $pia->getActivity()->getId());
        $stmt->bindValue(":id", $pia->getId());

        $stmt->execute();
    }

    // DELETE
    public function delete(int $id): void
    {
        $stmt = $this->connection->prepare("DELETE FROM person_in_activity WHERE id = :id");
        $stmt->bindValue(":id", $id);
        $stmt->execute();
    }

    // SELECT ONE
    public function getId(int $id)
    {
        $stmt = $this->connection->prepare("SELECT * FROM person_in_activity WHERE id = :id");
        $stmt->bindValue(":id", $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // SELECT ALL
    public function getAll(): array
    {
        $stmt = $this->connection->query("SELECT * FROM person_in_activity ORDER BY date DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
