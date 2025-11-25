<?php
class PersonInActivity {
    private ?int $Id;
    private ?string $StartTime;
    private ?string $EndTime;
    private ?string $Date;
    private ?int $AddressId;
    private ?int $ActivityId;
    private ?int $PersonId;

    public function __construct(?int $Id = null, ?string $StartTime = null, ?string $EndTime = null, ?string $Date = null, ?int $AddressId = null, ?int $ActivityId = null, ?int $PersonId = null)
    {
        $this->Id = $Id;
        $this->StartTime = $StartTime;
        $this->EndTime = $EndTime;
        $this->Date = $Date;
        $this->AddressId = $AddressId;
        $this->ActivityId = $ActivityId;
        $this->PersonId = $PersonId;
    }

    public function getId(): ?int { return $this->Id; }
    public function getStartTime(): ?string { return $this->StartTime; }
    public function getEndTime(): ?string { return $this->EndTime; }
    public function getDate(): ?string { return $this->Date; }
    public function getAddressId(): ?int { return $this->AddressId; }
    public function getActivityId(): ?int { return $this->ActivityId; }
    public function getPersonId(): ?int { return $this->PersonId; }
}
?>
