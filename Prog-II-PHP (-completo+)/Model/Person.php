<?php
class Person {
    private ?int $Id;
    private string $Name;
    private ?string $Email;
    private ?string $Phone;
    private ?string $DateOfBirth;
    private string $Cpf;
    private ?int $AddressId;

    public function __construct(?int $Id = null, string $Name = '', ?string $Email = null, ?string $Phone = null, ?string $DateOfBirth = null, string $Cpf = '', ?int $AddressId = null)
    {
        $this->Id = $Id;
        $this->Name = $Name;
        $this->Email = $Email;
        $this->Phone = $Phone;
        $this->DateOfBirth = $DateOfBirth;
        $this->Cpf = $Cpf;
        $this->AddressId = $AddressId;
    }

    public function getId(): ?int { return $this->Id; }
    public function getName(): string { return $this->Name; }
    public function getEmail(): ?string { return $this->Email; }
    public function getPhone(): ?string { return $this->Phone; }
    public function getDateOfBirth(): ?string { return $this->DateOfBirth; }
    public function getCpf(): string { return $this->Cpf; }
    public function getAddressId(): ?int { return $this->AddressId; }
}
?>
