<?php
class PersonInActivityRepository implements IPersonInActivityRepository
{
    private PDO $connection;
    public function __construct(PDO $connection) { $this->connection = $connection; }

    public function create(PersonInActivity $pia): void
    {
        $sql = "INSERT INTO person_in_activity (person_id, activity_id, start_time, end_time, date, address_id) VALUES (:person_id,:activity_id,:start_time,:end_time,:date,:address_id)";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':person_id' => $pia->getPersonId(),
            ':activity_id' => $pia->getActivityId(),
            ':start_time' => $pia->getStartTime(),
            ':end_time' => $pia->getEndTime(),
            ':date' => $pia->getDate(),
            ':address_id' => $pia->getAddressId()
        ]);
    }

    public function update(PersonInActivity $pia): void
    {
        $sql = "UPDATE person_in_activity SET person_id=:person_id,activity_id=:activity_id,start_time=:start_time,end_time=:end_time,date=:date,address_id=:address_id WHERE id=:id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':person_id' => $pia->getPersonId(),
            ':activity_id' => $pia->getActivityId(),
            ':start_time' => $pia->getStartTime(),
            ':end_time' => $pia->getEndTime(),
            ':date' => $pia->getDate(),
            ':address_id' => $pia->getAddressId(),
            ':id' => $pia->getId()
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->connection->prepare("DELETE FROM person_in_activity WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function getId(int $id)
    {
        $stmt = $this->connection->prepare("SELECT * FROM person_in_activity WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        return new PersonInActivity((int)$row['id'],$row['start_time'],$row['end_time'],$row['date'], isset($row['address_id']) ? (int)$row['address_id'] : null, isset($row['activity_id']) ? (int)$row['activity_id'] : null, isset($row['person_id']) ? (int)$row['person_id'] : null);
    }

    public function getAll(): array
    {
        $list = []; $stmt = $this->connection->query("SELECT * FROM person_in_activity ORDER BY id DESC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new PersonInActivity((int)$row['id'],$row['start_time'],$row['end_time'],$row['date'], isset($row['address_id']) ? (int)$row['address_id'] : null, isset($row['activity_id']) ? (int)$row['activity_id'] : null, isset($row['person_id']) ? (int)$row['person_id'] : null);
        }
        return $list;
    }
}
?>
