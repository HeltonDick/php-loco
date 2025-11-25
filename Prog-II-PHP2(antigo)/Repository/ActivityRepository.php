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
        $sql = "INSERT INTO activities (name, description) VALUES (:name, :description)";
        $stmt = $this->connection->prepare($sql);


        $stmt->bindValue(":name", $activity->getName());
        $stmt->bindValue(":description", $activity->getDescription());


        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao criar atividade.");
        }
    }

    public function update(Activity $activity): void
    {
        $sql = "UPDATE activities SET name = :name, description = :description WHERE id = :id";
        $stmt = $this->connection->prepare($sql);


        $stmt->bindValue(":name", $activity->getName());
        $stmt->bindValue(":description", $activity->getDescription());
        $stmt->bindValue(":id", $activity->getId(), PDO::PARAM_INT);


        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao atualizar atividade.");
        }
    }

    public function delete(int $id): void
    {
        $sql = "DELETE FROM activities WHERE id = :id";
        $stmt = $this->connection->prepare($sql);


        $stmt->bindValue(":id", $id, PDO::PARAM_INT);


        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao excluir atividade.");
        }
    }

    public function getId(int $id): ?Activity
    {
        $sql = "SELECT * FROM activities WHERE id = :id";
        $stmt = $this->connection->prepare($sql);


        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);


        if (!$row) {
        return null;
        }


        return new Activity(
            (int)$row["id"],
            $row["name"],
            $row["description"]
        );
    }

    public function getAll(): array
    {
        $list = [];


        $stmt = $this->connection->query("SELECT * FROM activities ORDER BY id DESC");


        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new Activity(
                (int)$row["id"],
                $row["name"],
                $row["description"]
            );
        }


        return $list;
    }
}

?>
