<?php

namespace App\Entity;

use App\Repository\ArchiveHistoriqueRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ArchiveHistoriqueRepository::class)]
class ArchiveHistorique
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $ArchiveConstat = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateArchived = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $reason = null;

    #[ORM\ManyToOne(inversedBy: 'archiveHistoriques')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $utilisateur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getArchiveConstat(): ?string
    {
        return $this->ArchiveConstat;
    }

    public function setArchiveConstat(string $ArchiveConstat): static
    {
        $this->ArchiveConstat = $ArchiveConstat;

        return $this;
    }

    public function getDateArchived(): ?\DateTimeInterface
    {
        return $this->dateArchived;
    }

    public function setDateArchived(?\DateTimeInterface $dateArchived): static
    {
        $this->dateArchived = $dateArchived;

        return $this;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function setReason(?string $reason): static
    {
        $this->reason = $reason;

        return $this;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): static
    {
        $this->utilisateur = $utilisateur;

        return $this;
    }
}
