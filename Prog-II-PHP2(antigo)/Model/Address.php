<?php

class Address {
    protected int $Id;
    protected string $Street;
    protected string $Neighborhood;
    protected int $Number;

    public function __construct(int $Id, string $Street, string $Neighborhood, int $Number)
    {
        $this->Id = $Id;
        $this->Street = $Street;
        $this->Neighborhood = $Neighborhood;
        $this->Number = $Number;
    }

    public function getId() : int { return $this->Id; }

    public function getStreet() : string { return $this->Street; }

    public function getNeighborhood() : string { return $this->Neighborhood; }

    public function getNumber() : int { return $this->Number; }
}

?>