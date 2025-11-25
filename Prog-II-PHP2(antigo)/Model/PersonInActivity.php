<?php

class PersonInActivity {
    // Primary key
    protected int $Id;

    protected DateTimeImmutable $StartTime;
    protected ?DateTimeImmutable $EndTime = null;

    protected ?DateTimeImmutable $Date;
    protected Address $Address;

    protected array $Persons = [];
    protected array $Institutions = [];

    protected Activity $activity;

    public function __construct(
        int $Id,
        DateTimeImmutable $StartTime,
        DateTimeImmutable $Date,
        Address $Address,
        Activity $Activity,
        ?DateTimeImmutable $EndTime = null
    ) 
    {
        $this->Id = $Id;
        $this->setStartTime($StartTime);
        if ($EndTime !== null) {
            $this->setEndTime($EndTime);
        }
        $this->Date = $Date;
        $this->Address = $Address;
        $this->activity = $Activity;
    }

    public function setStartTime(DateTimeImmutable $StartTime) : void {
        $this->StartTime = $StartTime;
    }

    // Validate that EndTime is greater than StartTime
    public function setEndTime(DateTimeImmutable $EndTime) : void {
        if ($EndTime <= $this->StartTime) {
            throw new InvalidArgumentException("A hora de término deve ser maior que a hora de início.");
        }
        $this->EndTime = $EndTime;
    }

    public function getId() : int {
        return $this->Id;
    }

    public function getStartTime() : DateTimeImmutable {
        return $this->StartTime;
    }

    public function getEndTime() : ?DateTimeImmutable {
        return $this->EndTime;
    }

    public function getDate() : DateTimeImmutable {
        return $this->Date;
    }

    public function getAddress() : Address {
        return $this->Address;
    }

    // Getters with formatted output
    public function getStartTimeFormatted() : string {
        return $this->StartTime->format("H:i");
    }

    public function getEndTimeFormatted() : ?string {
        return $this->EndTime?->format("H:i");
    }

    public function getDateFormatted() : string {
        return $this->Date->format("Y-m-d");
    }
    // Until here

    public function getActivity() : Activity {
        return $this->activity;
    }

    public function addPerson (Person $Person) : void {
        $this->Persons[] = $Person;
    }

    public function getPersons() : array {
        return $this->Persons;
    }

    public function addInstitutions (Institution $Institucion) : void {
        $this->Institutions[] = $Institucion;
    }

    public function getInstitutions() : array {
        return $this->Institutions;
    }
}

?>
