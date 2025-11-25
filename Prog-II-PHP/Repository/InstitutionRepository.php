<?php
class InstitutionRepository implements IInstitutionRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function create(Institution $institution): void {
        $sql = "INSERT INTO institutions (name, description, address_id) VALUES (:name, :description, :address_id)";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":name", $institution->getName());
        $stmt->bindValue(":description", $institution->getDescription());
        $stmt->bindValue(":address_id", $institution->getAddressId());

        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao criar instituição.");
        }
    }

    public function update(Institution $institution): void {
        $sql = "UPDATE institutions SET name = :name, description = :description, address_id = :address_id WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":name", $institution->getName());
        $stmt->bindValue(":description", $institution->getDescription());
        $stmt->bindValue(":address_id", $institution->getAddressId(), PDO::PARAM_INT);
        $stmt->bindValue(":id", $institution->getId(), PDO::PARAM_INT);

        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao atualizar instituição.");
        }
    }

    public function delete(int $id): void {
        $sql = "DELETE FROM institutions WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":id", $id, PDO::PARAM_INT);

        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao excluir instituição.");
        }
    }

    public function getId(int $id): ?Institution {
        $sql = "SELECT * FROM institutions WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Institution(
            (int)$row["id"],
            $row["name"],
            $row["description"],
            $row["address_id"] 
        );
    }

    public function getAll(): array {
        $list = [];

        $stmt = $this->connection->query("SELECT * FROM institutions ORDER BY id DESC");

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new Institution(
                (int)$row["id"],
                $row["name"],
                $row["description"],
                $row["address_id"]
            );
        }

        return $list;
    }

    public function getAllWithAddress(): array {
        $sql = "SELECT 
                    i.id AS institution_id,
                    i.name AS institution_name,
                    i.description AS institution_description,
                    a.street,
                    a.neighborhood,
                    a.number
                FROM institutions i
                LEFT JOIN addresses a 
                    ON i.address_id = a.id
                ORDER BY i.id DESC";

        $stmt = $this->connection->query($sql);
        $result = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = $row;
        }

        return $result;
    }
}
?>