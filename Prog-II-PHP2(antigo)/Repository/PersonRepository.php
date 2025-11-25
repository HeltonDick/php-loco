<?php

class PersonRepository implements IPersonRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function create(Person $person): void
    {
        $sql = "INSERT INTO persons (name, email, phone, date_of_birth, cpf)
                VALUES (:name, :email, :phone, :date_of_birth, :cpf)";

        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":name", $person->getName());
        $stmt->bindValue(":email", $person->getEmail());
        $stmt->bindValue(":phone", $person->getPhone());
        $stmt->bindValue(":date_of_birth", $person->getDateOfBirth()?->format("Y-m-d"));
        $stmt->bindValue(":cpf", (string)$person->getCpf());

        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao criar pessoa.");
        }
    }

    public function update(Person $person): void
    {
        $sql = "UPDATE persons
                SET name = :name, email = :email, phone = :phone, date_of_birth = :date_of_birth, cpf = :cpf
                WHERE id = :id";

        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":name", $person->getName());
        $stmt->bindValue(":email", $person->getEmail());
        $stmt->bindValue(":phone", $person->getPhone());
        $stmt->bindValue(":date_of_birth", $person->getDateOfBirth()?->format("Y-m-d"));
        $stmt->bindValue(":cpf", (string)$person->getCpf());
        $stmt->bindValue(":id", $person->getId(), PDO::PARAM_INT);

        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao atualizar pessoa.");
        }
    }

    public function delete(int $id): void
    {
        $sql = "DELETE FROM persons WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":id", $id, PDO::PARAM_INT);

        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao excluir pessoa.");
        }
    }

    public function getId(int $id): ?Person
    {
        $sql = "SELECT * FROM persons WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) return null;

        return new Person(
            (int)$row["id"],
            $row["name"],
            $row["email"],
            $row["phone"],
            $row["date_of_birth"] ? new DateTimeImmutable($row["date_of_birth"]) : null,
            $row["cpf"]
        );
    }

    public function getAll(): array
    {
        $list = [];
        $stmt = $this->connection->query("SELECT * FROM persons ORDER BY id DESC");

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new Person(
                (int)$row["id"],
                $row["name"],
                $row["email"],
                $row["phone"],
                $row["date_of_birth"] ? new DateTimeImmutable($row["date_of_birth"]) : null,
                $row["cpf"]
            );
        }

        return $list;
    }
}

?>
