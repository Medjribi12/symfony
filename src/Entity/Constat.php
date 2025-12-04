<?php

namespace App\Entity;

use App\Enum\CircumstancesType;
use App\Enum\StatusType;
use App\Repository\ConstatRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ConstatRepository::class)]
class Constat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Driver 1 Information
    #[ORM\Column(length: 255)]
    private ?string $Nom = null;

    #[ORM\Column(length: 255)]
    private ?string $Prenom = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $cin1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $email1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $assurance1 = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $visitAssurance1Start = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $visitAssurance1End = null;

    // Driver 1 Circumstances
    #[ORM\Column(enumType: CircumstancesType::class, nullable: true)]
    private ?CircumstancesType $circumstances1 = null;

    // Driver 2 Information
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nom2 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $prenom2 = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $cin2 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $email2 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $assurance2 = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $visitAssurance2Start = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $visitAssurance2End = null;

    // Driver 2 Circumstances
    #[ORM\Column(enumType: CircumstancesType::class, nullable: true)]
    private ?CircumstancesType $circumstances2 = null;

    // Accident Information
    #[ORM\Column(length: 255)]
    private ?string $DateAccident = null;

    #[ORM\Column(length: 255)]
    private ?string $LieuAccident = null;

    #[ORM\Column(length: 255)]
    private ?string $Description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Temoins = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Rapport = null;

    #[ORM\Column(enumType: StatusType::class)]
    private ?StatusType $status = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $pathAccident = null;

    #[ORM\ManyToOne(inversedBy: 'constats')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Voiture $voiture1 = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Voiture $voiture2 = null;

    /**
     * @var Collection<int, ConstatImage>
     */
    #[ORM\OneToMany(targetEntity: ConstatImage::class, mappedBy: 'constat', cascade: ['persist', 'remove'])]
    private Collection $constatImages;

    /**
     * @var Collection<int, Utilisateur>
     */
    #[ORM\ManyToMany(targetEntity: Utilisateur::class, inversedBy: 'constats')]
    private Collection $Utilisateurs;

    public function __construct()
    {
        $this->Utilisateurs = new ArrayCollection();
        $this->constatImages = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->Nom;
    }

    public function setNom(string $Nom): static
    {
        $this->Nom = $Nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->Prenom;
    }

    public function setPrenom(string $Prenom): static
    {
        $this->Prenom = $Prenom;

        return $this;
    }

    public function getDateAccident(): ?string
    {
        return $this->DateAccident;
    }

    public function setDateAccident(string $DateAccident): static
    {
        $this->DateAccident = $DateAccident;

        return $this;
    }

    public function getLieuAccident(): ?string
    {
        return $this->LieuAccident;
    }

    public function setLieuAccident(string $LieuAccident): static
    {
        $this->LieuAccident = $LieuAccident;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->Description;
    }

    public function setDescription(string $Description): static
    {
        $this->Description = $Description;

        return $this;
    }

    public function getTemoins(): ?string
    {
        return $this->Temoins;
    }

    public function setTemoins(string $Temoins): static
    {
        $this->Temoins = $Temoins;

        return $this;
    }

    public function getRapport(): ?string
    {
        return $this->Rapport;
    }

    public function setRapport(string $Rapport): static
    {
        $this->Rapport = $Rapport;

        return $this;
    }

    public function getStatus(): ?StatusType
    {
        return $this->status;
    }

    public function setStatus(StatusType $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getPathAccident(): ?string
    {
        return $this->pathAccident;
    }

    public function setPathAccident(?string $pathAccident): static
    {
        $this->pathAccident = $pathAccident;

        return $this;
    }

    public function getVoiture1(): ?Voiture
    {
        return $this->voiture1;
    }

    public function setVoiture1(?Voiture $voiture1): static
    {
        $this->voiture1 = $voiture1;

        return $this;
    }

    public function getVoiture2(): ?Voiture
    {
        return $this->voiture2;
    }

    public function setVoiture2(?Voiture $voiture2): static
    {
        $this->voiture2 = $voiture2;

        return $this;
    }

    // Legacy compatibility - maps to voiture1
    public function getVoiture(): ?Voiture
    {
        return $this->voiture1;
    }

    public function setVoiture(?Voiture $voiture): static
    {
        $this->voiture1 = $voiture;

        return $this;
    }

    public function getCin1(): ?string
    {
        return $this->cin1;
    }

    public function setCin1(?string $cin1): static
    {
        $this->cin1 = $cin1;

        return $this;
    }

    public function getEmail1(): ?string
    {
        return $this->email1;
    }

    public function setEmail1(?string $email1): static
    {
        $this->email1 = $email1;

        return $this;
    }

    public function getAssurance1(): ?string
    {
        return $this->assurance1;
    }

    public function setAssurance1(?string $assurance1): static
    {
        $this->assurance1 = $assurance1;

        return $this;
    }

    public function getVisitAssurance1Start(): ?\DateTimeInterface
    {
        return $this->visitAssurance1Start;
    }

    public function setVisitAssurance1Start(?\DateTimeInterface $visitAssurance1Start): static
    {
        $this->visitAssurance1Start = $visitAssurance1Start;

        return $this;
    }

    public function getVisitAssurance1End(): ?\DateTimeInterface
    {
        return $this->visitAssurance1End;
    }

    public function setVisitAssurance1End(?\DateTimeInterface $visitAssurance1End): static
    {
        $this->visitAssurance1End = $visitAssurance1End;

        return $this;
    }

    public function getNom2(): ?string
    {
        return $this->nom2;
    }

    public function setNom2(?string $nom2): static
    {
        $this->nom2 = $nom2;

        return $this;
    }

    public function getPrenom2(): ?string
    {
        return $this->prenom2;
    }

    public function setPrenom2(?string $prenom2): static
    {
        $this->prenom2 = $prenom2;

        return $this;
    }

    public function getCin2(): ?string
    {
        return $this->cin2;
    }

    public function setCin2(?string $cin2): static
    {
        $this->cin2 = $cin2;

        return $this;
    }

    public function getEmail2(): ?string
    {
        return $this->email2;
    }

    public function setEmail2(?string $email2): static
    {
        $this->email2 = $email2;

        return $this;
    }

    public function getAssurance2(): ?string
    {
        return $this->assurance2;
    }

    public function setAssurance2(?string $assurance2): static
    {
        $this->assurance2 = $assurance2;

        return $this;
    }

    public function getVisitAssurance2Start(): ?\DateTimeInterface
    {
        return $this->visitAssurance2Start;
    }

    public function setVisitAssurance2Start(?\DateTimeInterface $visitAssurance2Start): static
    {
        $this->visitAssurance2Start = $visitAssurance2Start;

        return $this;
    }

    public function getVisitAssurance2End(): ?\DateTimeInterface
    {
        return $this->visitAssurance2End;
    }

    public function setVisitAssurance2End(?\DateTimeInterface $visitAssurance2End): static
    {
        $this->visitAssurance2End = $visitAssurance2End;

        return $this;
    }

    /**
     * @return Collection<int, Utilisateur>
     */
    public function getUtilisateurs(): Collection
    {
        return $this->Utilisateurs;
    }

    public function addUtilisateur(Utilisateur $utilisateur): static
    {
        if (!$this->Utilisateurs->contains($utilisateur)) {
            $this->Utilisateurs->add($utilisateur);
        }

        return $this;
    }

    public function removeUtilisateur(Utilisateur $utilisateur): static
    {
        $this->Utilisateurs->removeElement($utilisateur);

        return $this;
    }

    /**
     * @return Collection<int, ConstatImage>
     */
    public function getConstatImages(): Collection
    {
        return $this->constatImages;
    }

    public function addConstatImage(ConstatImage $constatImage): static
    {
        if (!$this->constatImages->contains($constatImage)) {
            $this->constatImages->add($constatImage);
            $constatImage->setConstat($this);
        }

        return $this;
    }

    public function removeConstatImage(ConstatImage $constatImage): static
    {
        if ($this->constatImages->removeElement($constatImage)) {
            // set the owning side to null (unless already changed)
            if ($constatImage->getConstat() === $this) {
                $constatImage->setConstat(null);
            }
        }

        return $this;
    }

    public function getCircumstances1(): ?CircumstancesType
    {
        return $this->circumstances1;
    }

    public function setCircumstances1(?CircumstancesType $circumstances1): static
    {
        $this->circumstances1 = $circumstances1;

        return $this;
    }

    public function getCircumstances2(): ?CircumstancesType
    {
        return $this->circumstances2;
    }

    public function setCircumstances2(?CircumstancesType $circumstances2): static
    {
        $this->circumstances2 = $circumstances2;

        return $this;
    }
}
