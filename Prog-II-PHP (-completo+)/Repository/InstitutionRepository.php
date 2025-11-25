<?php
class InstitutionRepository implements IInstitutionRepository
{
    private PDO $connection;
    public function __construct(PDO $connection) { $this->connection = $connection; }

    public function create(Institution $inst): void
    {
        $sql = "INSERT INTO institutions (name, description, address_id) VALUES (:name,:description,:address_id)";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':name'=>$inst->getName(),':description'=>$inst->getDescription(),':address_id'=>$inst->getAddressId()]);
    }

    public function update(Institution $inst): void
    {
        $sql = "UPDATE institutions SET name=:name,description=:description,address_id=:address_id WHERE id=:id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':name'=>$inst->getName(),':description'=>$inst->getDescription(),':address_id'=>$inst->getAddressId(),':id'=>$inst->getId()]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->connection->prepare("DELETE FROM institutions WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function getId(int $id)
    {
        $stmt = $this->connection->prepare("SELECT * FROM institutions WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        return new Institution((int)$row['id'],$row['name'],$row['description'], isset($row['address_id']) ? (int)$row['address_id'] : null);
    }

    public function getAll(): array
    {
        $list = []; $stmt = $this->connection->query("SELECT * FROM institutions ORDER BY id DESC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new Institution((int)$row['id'],$row['name'],$row['description'], isset($row['address_id']) ? (int)$row['address_id'] : null);
        }
        return $list;
    }
}
?>
