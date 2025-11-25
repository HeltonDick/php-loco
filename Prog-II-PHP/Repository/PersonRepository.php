<?php
class PersonRepository implements IPersonRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function create(Person $person): void {
        $sql = "INSERT INTO persons (name, phone, address_id) VALUES (:name, :phone, :address_id)";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":name", $person->getName());
        $stmt->bindValue(":phone", $person->getPhone());
        $stmt->bindValue(":address_id", $person->getAddressId(), PDO::PARAM_INT);

        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao criar pessoa.");
        }
    }

    public function update(Person $person): void {
        $sql = "UPDATE persons SET name = :name, phone = :phone, address_id = :address_id WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":name", $person->getName());
        $stmt->bindValue(":phone", $person->getPhone());
        $stmt->bindValue(":address_id", $person->getAddressId(), PDO::PARAM_INT);
        $stmt->bindValue(":id", $person->getId(), PDO::PARAM_INT);

        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao atualizar atividade.");
        }
    }

    public function delete(int $id): void {
        $sql = "DELETE FROM persons WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":id", $id, PDO::PARAM_INT);

        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao excluir pessoa.");
        }
    }

    public function getId(int $id): ?Person {
        $sql = "SELECT * FROM persons WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Person(
            (int)$row["id"],
            $row["name"],
            $row["phone"],
            $row["address_id"]
        );
    }

    public function getAll(): array {
        $list = [];

        $stmt = $this->connection->query("SELECT * FROM persons ORDER BY id DESC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new Person(
                (int)$row["id"],
                $row["name"],
                $row["phone"],
                $row["address_id"]
            );
        }

        return $list;
    }


    // NOVO
    public function getAllWithAddress(): array {
    $sql = "SELECT 
                p.id AS person_id,
                p.name AS person_name,
                p.phone AS person_phone,
                a.street,
                a.neighborhood,
                a.number
            FROM persons p
            LEFT JOIN addresses a ON p.address_id = a.id
            ORDER BY p.id DESC";

    $stmt = $this->connection->query($sql);
    $result = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $result[] = $row;
    }

    return $result;
    }
}
?>