<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    private ?string $region = null;

    #[ORM\Column(length: 255)]
    private ?string $image = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 100)]
    private ?string $prenom = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $dateNaissance = null;

    #[ORM\Column(length: 20, unique: true, nullable: true)]
    private ?string $cin = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresse = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $permisConduiteNumber = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $permisDeliveryDate = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $insuranceCompany = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $insurancePolicyNumber = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $insuranceCheckDate = null;

    #[ORM\Column(type: 'boolean')]
    private bool $isConstatDriver = false;

    /**
     * @var Collection<int, Notification>
     */
    #[ORM\OneToMany(targetEntity: Notification::class, mappedBy: 'destinataire')]
    private Collection $Notificaitons;

    /**
     * @var Collection<int, Constat>
     */
    #[ORM\ManyToMany(targetEntity: Constat::class, mappedBy: 'Utilisateurs')]
    private Collection $constats;

    /**
     * @var Collection<int, Role>
     */
    #[ORM\ManyToMany(targetEntity: Role::class, inversedBy: 'utilisateurs')]
    private Collection $Role;

    /**
     * @var Collection<int, ArchiveHistorique>
     */
    #[ORM\OneToMany(targetEntity: ArchiveHistorique::class, mappedBy: 'utilisateur')]
    private Collection $archiveHistoriques;

    public function __construct()
    {
        $this->Notificaitons = new ArrayCollection();
        $this->constats = new ArrayCollection();
        $this->Role = new ArrayCollection();
        $this->archiveHistoriques = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    public function getRegion(): ?string
    {
        return $this->region;
    }

    public function setRegion(string $region): static
    {
        $this->region = $region;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(string $image): static
    {
        $this->image = $image;

        return $this;
    }

    /**
     * @return Collection<int, Notification>
     */
    public function getNotificaitons(): Collection
    {
        return $this->Notificaitons;
    }

    public function addNotificaiton(Notification $notificaiton): static
    {
        if (!$this->Notificaitons->contains($notificaiton)) {
            $this->Notificaitons->add($notificaiton);
            $notificaiton->setDestinataire($this);
        }

        return $this;
    }

    public function removeNotificaiton(Notification $notificaiton): static
    {
        if ($this->Notificaitons->removeElement($notificaiton)) {
            // set the owning side to null (unless already changed)
            if ($notificaiton->getDestinataire() === $this) {
                $notificaiton->setDestinataire(null);
            }
        }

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
            $constat->addUtilisateur($this);
        }

        return $this;
    }

    public function removeConstat(Constat $constat): static
    {
        if ($this->constats->removeElement($constat)) {
            $constat->removeUtilisateur($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Role>
     */
    public function getRole(): Collection
    {
        return $this->Role;
    }

    public function addRole(Role $role): static
    {
        if (!$this->Role->contains($role)) {
            $this->Role->add($role);
        }

        return $this;
    }

    public function removeRole(Role $role): static
    {
        $this->Role->removeElement($role);

        return $this;
    }

    /**
     * @return Collection<int, ArchiveHistorique>
     */
    public function getArchiveHistoriques(): Collection
    {
        return $this->archiveHistoriques;
    }

    public function addArchiveHistorique(ArchiveHistorique $archiveHistorique): static
    {
        if (!$this->archiveHistoriques->contains($archiveHistorique)) {
            $this->archiveHistoriques->add($archiveHistorique);
            $archiveHistorique->setUserId($this);
        }

        return $this;
    }

    public function removeArchiveHistorique(ArchiveHistorique $archiveHistorique): static
    {
        if ($this->archiveHistoriques->removeElement($archiveHistorique)) {
            // set the owning side to null (unless already changed)
            if ($archiveHistorique->getUserId() === $this) {
                $archiveHistorique->setUserId(null);
            }
        }

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getDateNaissance(): ?\DateTimeInterface
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(?\DateTimeInterface $dateNaissance): static
    {
        $this->dateNaissance = $dateNaissance;

        return $this;
    }

    public function getCin(): ?string
    {
        return $this->cin;
    }

    public function setCin(?string $cin): static
    {
        $this->cin = $cin;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): static
    {
        $this->adresse = $adresse;
        return $this;
    }

    public function getPermisConduiteNumber(): ?string
    {
        return $this->permisConduiteNumber;
    }

    public function setPermisConduiteNumber(?string $permisConduiteNumber): static
    {
        $this->permisConduiteNumber = $permisConduiteNumber;
        return $this;
    }

    public function getPermisDeliveryDate(): ?\DateTimeInterface
    {
        return $this->permisDeliveryDate;
    }

    public function setPermisDeliveryDate(?\DateTimeInterface $permisDeliveryDate): static
    {
        $this->permisDeliveryDate = $permisDeliveryDate;
        return $this;
    }

    public function getInsuranceCompany(): ?string
    {
        return $this->insuranceCompany;
    }

    public function setInsuranceCompany(?string $insuranceCompany): static
    {
        $this->insuranceCompany = $insuranceCompany;
        return $this;
    }

    public function getInsurancePolicyNumber(): ?string
    {
        return $this->insurancePolicyNumber;
    }

    public function setInsurancePolicyNumber(?string $insurancePolicyNumber): static
    {
        $this->insurancePolicyNumber = $insurancePolicyNumber;
        return $this;
    }

    public function getInsuranceCheckDate(): ?\DateTimeInterface
    {
        return $this->insuranceCheckDate;
    }

    public function setInsuranceCheckDate(?\DateTimeInterface $insuranceCheckDate): static
    {
        $this->insuranceCheckDate = $insuranceCheckDate;
        return $this;
    }

    public function isConstatDriver(): bool
    {
        return $this->isConstatDriver;
    }

    public function setConstatDriver(bool $isConstatDriver): static
    {
        $this->isConstatDriver = $isConstatDriver;
        return $this;
    }
}
