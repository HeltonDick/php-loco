<?php
class ActivityRepository implements IActivityRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function create(Activity $activity): void
    {
        $sql = "INSERT INTO activities (name, description, address_id) VALUES (:name, :description, :address_id)";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(":name", $activity->getName());
        $stmt->bindValue(":description", $activity->getDescription());
        $stmt->bindValue(":address_id", $activity->getAddressId());
        $stmt->execute();
    }

    public function update(Activity $activity): void
    {
        $sql = "UPDATE activities SET name = :name, description = :description, address_id = :address_id WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(":name", $activity->getName());
        $stmt->bindValue(":description", $activity->getDescription());
        $stmt->bindValue(":address_id", $activity->getAddressId());
        $stmt->bindValue(":id", $activity->getId(), PDO::PARAM_INT);
        $stmt->execute();
    }

    public function delete(int $id): void
    {
        $stmt = $this->connection->prepare("DELETE FROM activities WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function getId(int $id): ?Activity
    {
        $stmt = $this->connection->prepare("SELECT * FROM activities WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        return new Activity((int)$row['id'],$row['name'],$row['description'], isset($row['address_id']) ? (int)$row['address_id'] : null);
    }

    public function getAll(): array
    {
        $list = [];
        $stmt = $this->connection->query("SELECT * FROM activities ORDER BY id DESC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new Activity((int)$row['id'],$row['name'],$row['description'], isset($row['address_id']) ? (int)$row['address_id'] : null);
        }
        return $list;
    }
}
?>
