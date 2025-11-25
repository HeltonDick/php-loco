<?php
class PersonRepository implements IPersonRepository
{
    private PDO $connection;
    public function __construct(PDO $connection) { $this->connection = $connection; }

    public function create(Person $person): void
    {
        $sql = "INSERT INTO persons (name, email, phone, date_of_birth, cpf, address_id) VALUES (:name,:email,:phone,:dob,:cpf,:address_id)";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':name'=>$person->getName(),
            ':email'=>$person->getEmail(),
            ':phone'=>$person->getPhone(),
            ':dob'=>$person->getDateOfBirth(),
            ':cpf'=>$person->getCpf(),
            ':address_id'=>$person->getAddressId()
        ]);
    }

    public function update(Person $person): void
    {
        $sql = "UPDATE persons SET name=:name,email=:email,phone=:phone,date_of_birth=:dob,cpf=:cpf,address_id=:address_id WHERE id=:id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':name'=>$person->getName(),
            ':email'=>$person->getEmail(),
            ':phone'=>$person->getPhone(),
            ':dob'=>$person->getDateOfBirth(),
            ':cpf'=>$person->getCpf(),
            ':address_id'=>$person->getAddressId(),
            ':id'=>$person->getId()
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->connection->prepare("DELETE FROM persons WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function getId(int $id)
    {
        $stmt = $this->connection->prepare("SELECT * FROM persons WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        return new Person((int)$row['id'],$row['name'],$row['email'],$row['phone'],$row['date_of_birth'],$row['cpf'], isset($row['address_id']) ? (int)$row['address_id'] : null);
    }

    public function getAll(): array
    {
        $list = []; $stmt = $this->connection->query("SELECT * FROM persons ORDER BY id DESC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new Person((int)$row['id'],$row['name'],$row['email'],$row['phone'],$row['date_of_birth'],$row['cpf'], isset($row['address_id']) ? (int)$row['address_id'] : null);
        }
        return $list;
    }
}
?>
