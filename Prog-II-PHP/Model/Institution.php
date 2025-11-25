<?php

class Institution {
    private ?int $Id;
    private string $Name;
    private string $Description;
    private string $Address;

    public function __construct(?int $Id, string $Name, string $Description)
    {
        $this->Id = $Id;
        $this->Name = $Name;
        $this->Description = $Description;
    }

    public function getId(): ?int { return $this->Id; }
    public function getName(): string { return $this->Name; }
    public function getDescription(): string { return $this->Description; }
}

?>
