<?php

namespace App\Entity;

use App\Repository\ConstatImageRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ConstatImageRepository::class)]
class ConstatImage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $imagePath = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageDescription = null;

    #[ORM\ManyToOne(inversedBy: 'constatImages')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Constat $constat = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getImagePath(): ?string
    {
        return $this->imagePath;
    }

    public function setImagePath(string $imagePath): static
    {
        $this->imagePath = $imagePath;

        return $this;
    }

    public function getImageDescription(): ?string
    {
        return $this->imageDescription;
    }

    public function setImageDescription(?string $imageDescription): static
    {
        $this->imageDescription = $imageDescription;

        return $this;
    }

    public function getConstat(): ?Constat
    {
        return $this->constat;
    }

    public function setConstat(?Constat $constat): static
    {
        $this->constat = $constat;

        return $this;
    }
}
