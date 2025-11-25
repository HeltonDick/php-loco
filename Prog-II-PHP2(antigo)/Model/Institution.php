<?php

class Institution {
    protected int $Id;
    protected string $Name;
    protected string $Description;
    protected Address $Address;

    public function __construct(int $Id, string $Name, string $Description, Address $Address)
    {
        $this->Id = $Id;
        $this->Name = $Name;
        $this->Description = $Description;
        $this->Address = $Address;
    }
    
    public function getId(): int { return $this->Id; }

    public function getName(): string { return $this->Name; }

    public function getDescription(): string { return $this->Description; }

    public function getAddress(): Address { return $this->Address; }
}

?>