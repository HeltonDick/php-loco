<?php

class Person {
    protected int $Id;
    protected string $Name;
    protected ?string $Email;
    protected ?string $Phone;
    protected ?DateTimeImmutable $DateOfBirth = null;
    private Cpf $Cpf; 

    public function __construct(int $Id, string $Name, ?string $Email, ?string $Phone, ?DateTimeImmutable $DateOfBirth = null, string $Cpf)
    {
        $this->Id = $Id;
        $this->Name = $Name;
        $this->Email = $Email;
        $this->Phone = $Phone;
        if ($DateOfBirth !== null) {
            $this->setDateOfBirth($DateOfBirth);
        }
        $this->Cpf = new Cpf($Cpf);
    }

    public function getId() : int { return $this->Id; }

    public function getName() : string { return $this->Name; }

    public function getEmail() : string { return $this->Email; }

    public function getPhone() : string { return $this->Phone; }

    public function getCpf() : Cpf { return $this->Cpf; }

    public function getDateOfBirth(): ?DateTimeImmutable {
        return$this->DateOfBirth;
    }

    // Validate that the person is at least 13 years old
    public function setDateOfBirth(DateTimeImmutable $Date): void {
        $today = new DateTimeImmutable();
        $age = $today->diff($Date)->y;

        if ($age < 13) {
            throw new InvalidArgumentException("A idade mínima para atividades voluntária é 13 anos.");
        }

        $this->DateOfBirth = $Date;
    }
}

?>