<?php
class Address {
    private ?int $Id;
    private string $Street;
    private string $Neighborhood;
    private int $Number;

    public function __construct(?int $Id = null, string $Street = '', string $Neighborhood = '', int $Number = 0)
    {
        $this->Id = $Id;
        $this->Street = $Street;
        $this->Neighborhood = $Neighborhood;
        $this->Number = $Number;
    }

    public function getId(): ?int { return $this->Id; }
    public function getStreet(): string { return $this->Street; }
    public function getNeighborhood(): string { return $this->Neighborhood; }
    public function getNumber(): int { return $this->Number; }
}
?>
