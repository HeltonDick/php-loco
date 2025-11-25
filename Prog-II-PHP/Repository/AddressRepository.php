<?php
class AddressRepository implements IAddressRepository 
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function create(Address $address): void {
        $sql = "INSERT INTO addresses (street, neighborhood, number) VALUES (:street, :neighborhood, :number)";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":street", $address->getStreet());
        $stmt->bindValue(":neighborhood", $address->getNeighborhood());
        $stmt->bindValue(":number", $address->getNumber());

        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao criar endereço.");
        }
    }

    public function update(Address $address): void {
        $sql = "UPDATE addresses SET street = :street, neighborhood = :neighborhood, number = :number WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":street", $address->getStreet());
        $stmt->bindValue(":neighborhood", $address->getNeighborhood());
        $stmt->bindValue(":number", $address->getNumber());
        $stmt->bindValue(":id", $address->getId(), PDO::PARAM_INT);

        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao atualizar endereço.");
        }
    }

    public function delete(int $id): void {
        $sql = "DELETE FROM addresses WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":id", $id, PDO::PARAM_INT);

        if (!$stmt->execute()) {
            throw new RuntimeException("Erro ao excluir endereço.");
        }
    }

    public function getId(int $id): ?Address {
        $sql = "SELECT * FROM addresses WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Address(
            (int)$row["id"],
            $row["street"],
            $row["neighborhood"],
            $row["number"]
        );
    }

    public function getAll(): array {
        $list = [];

        $stmt = $this->connection->query("SELECT * FROM addresses ORDER BY id DESC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new Address(
                (int)$row["id"],
                $row["street"],
                $row["neighborhood"],
                $row["number"]
            );
        }

        return $list;
    }
}
?>