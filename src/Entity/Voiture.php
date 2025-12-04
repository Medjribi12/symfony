<?php

namespace App\Entity;

use App\Enum\CircumstancesType;
use App\Repository\VoitureRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VoitureRepository::class)]
class Voiture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $marque = null;

    #[ORM\Column(length: 255)]
    private ?string $modele = null;

    #[ORM\Column(length: 255)]
    private ?string $couleur = null;

    #[ORM\Column(length: 50)]
    private ?string $immatriculation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numeroMoteur = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numeroChassis = null;

    // Vehicle Insurance Information
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $vehicleAssurerName = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $policyNumber = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $insuranceAgency = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $attestationValidDate = null;

    // Vehicle Additional Information
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $vehicleType = null;

    #[ORM\Column(nullable: true)]
    private ?int $numberOfSeats = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $totalMass = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $maxMass = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $registrationDate = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $enginePower = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $technicalCheckDate = null;

    // Accident Circumstances
    #[ORM\Column(enumType: CircumstancesType::class, nullable: true)]
    private ?CircumstancesType $circumstance = null;

    /**
     * @var Collection<int, Constat>
     */
    #[ORM\OneToMany(targetEntity: Constat::class, mappedBy: 'voiture')]
    private Collection $constats;

    public function __construct()
    {
        $this->constats = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(string $marque): static
    {
        $this->marque = $marque;

        return $this;
    }

    public function getModele(): ?string
    {
        return $this->modele;
    }

    public function setModele(string $modele): static
    {
        $this->modele = $modele;

        return $this;
    }

    public function getCouleur(): ?string
    {
        return $this->couleur;
    }

    public function setCouleur(string $couleur): static
    {
        $this->couleur = $couleur;

        return $this;
    }

    public function getImmatriculation(): ?string
    {
        return $this->immatriculation;
    }

    public function setImmatriculation(string $immatriculation): static
    {
        $this->immatriculation = $immatriculation;

        return $this;
    }

    public function getNumeroMoteur(): ?string
    {
        return $this->numeroMoteur;
    }

    public function setNumeroMoteur(?string $numeroMoteur): static
    {
        $this->numeroMoteur = $numeroMoteur;

        return $this;
    }

    public function getNumeroChassis(): ?string
    {
        return $this->numeroChassis;
    }

    public function setNumeroChassis(?string $numeroChassis): static
    {
        $this->numeroChassis = $numeroChassis;

        return $this;
    }

    public function getVehicleAssurerName(): ?string
    {
        return $this->vehicleAssurerName;
    }

    public function setVehicleAssurerName(?string $vehicleAssurerName): static
    {
        $this->vehicleAssurerName = $vehicleAssurerName;
        return $this;
    }

    public function getPolicyNumber(): ?string
    {
        return $this->policyNumber;
    }

    public function setPolicyNumber(?string $policyNumber): static
    {
        $this->policyNumber = $policyNumber;
        return $this;
    }

    public function getInsuranceAgency(): ?string
    {
        return $this->insuranceAgency;
    }

    public function setInsuranceAgency(?string $insuranceAgency): static
    {
        $this->insuranceAgency = $insuranceAgency;
        return $this;
    }

    public function getAttestationValidDate(): ?\DateTimeInterface
    {
        return $this->attestationValidDate;
    }

    public function setAttestationValidDate(?\DateTimeInterface $attestationValidDate): static
    {
        $this->attestationValidDate = $attestationValidDate;
        return $this;
    }

    public function getVehicleType(): ?string
    {
        return $this->vehicleType;
    }

    public function setVehicleType(?string $vehicleType): static
    {
        $this->vehicleType = $vehicleType;
        return $this;
    }

    public function getNumberOfSeats(): ?int
    {
        return $this->numberOfSeats;
    }

    public function setNumberOfSeats(?int $numberOfSeats): static
    {
        $this->numberOfSeats = $numberOfSeats;
        return $this;
    }

    public function getTotalMass(): ?string
    {
        return $this->totalMass;
    }

    public function setTotalMass(?string $totalMass): static
    {
        $this->totalMass = $totalMass;
        return $this;
    }

    public function getMaxMass(): ?string
    {
        return $this->maxMass;
    }

    public function setMaxMass(?string $maxMass): static
    {
        $this->maxMass = $maxMass;
        return $this;
    }

    public function getRegistrationDate(): ?\DateTimeInterface
    {
        return $this->registrationDate;
    }

    public function setRegistrationDate(?\DateTimeInterface $registrationDate): static
    {
        $this->registrationDate = $registrationDate;
        return $this;
    }

    public function getEnginePower(): ?string
    {
        return $this->enginePower;
    }

    public function setEnginePower(?string $enginePower): static
    {
        $this->enginePower = $enginePower;
        return $this;
    }

    public function getTechnicalCheckDate(): ?\DateTimeInterface
    {
        return $this->technicalCheckDate;
    }

    public function setTechnicalCheckDate(?\DateTimeInterface $technicalCheckDate): static
    {
        $this->technicalCheckDate = $technicalCheckDate;
        return $this;
    }

    /**
     * @return Collection<int, Constat>
     */
    public function getConstats(): Collection
    {
        return $this->constats;
    }

    public function addConstat(Constat $constat): static
    {
        if (!$this->constats->contains($constat)) {
            $this->constats->add($constat);
            $constat->setVoiture($this);
        }

        return $this;
    }

    public function removeConstat(Constat $constat): static
    {
        if ($this->constats->removeElement($constat)) {
            // set the owning side to null (unless already changed)
            if ($constat->getVoiture() === $this) {
                $constat->setVoiture(null);
            }
        }

        return $this;
    }

    public function getCircumstance(): ?CircumstancesType
    {
        return $this->circumstance;
    }

    public function setCircumstance(?CircumstancesType $circumstance): static
    {
        $this->circumstance = $circumstance;

        return $this;
    }
}
