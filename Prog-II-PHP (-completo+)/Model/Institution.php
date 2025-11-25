<?php
class Institution {
    private ?int $Id;
    private string $Name;
    private string $Description;
    private ?int $AddressId;

    public function __construct(?int $Id = null, string $Name = '', string $Description = '', ?int $AddressId = null)
    {
        $this->Id = $Id;
        $this->Name = $Name;
        $this->Description = $Description;
        $this->AddressId = $AddressId;
    }

    public function getId(): ?int { return $this->Id; }
    public function getName(): string { return $this->Name; }
    public function getDescription(): string { return $this->Description; }
    public function getAddressId(): ?int { return $this->AddressId; }
}
?>
