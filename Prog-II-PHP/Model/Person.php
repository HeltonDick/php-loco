<?php
class Person {
    private ?int $Id;
    private string $Name;
    private ?string $Phone;
    private ?int $AddressId;

    public function __construct(?int $Id, string $Name, ?string $Phone, ?int $AddressId = null)
    {
        $this->Id = $Id;
        $this->Name = $Name;
        $this->Phone = $Phone;
        $this->AddressId = $AddressId;
    }

    public function getId(): ?int { return $this->Id; }
    public function getName(): string { return $this->Name; }
    public function getPhone(): ?string { return $this->Phone; }
    public function getAddressId(): ?int { return $this->AddressId; }
}



?>