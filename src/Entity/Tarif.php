<?php

namespace App\Entity;

use App\Repository\TarifRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TarifRepository::class)]
class Tarif
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $destination = null;

    #[ORM\Column]
    private ?int $prixBase = null;

    #[ORM\Column]
    private ?int $prixParKg = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDestination(): ?string
    {
        return $this->destination;
    }

    public function setDestination(string $destination): static
    {
        $this->destination = $destination;

        return $this;
    }

    public function getPrixBase(): ?int
    {
        return $this->prixBase;
    }

    public function setPrixBase(int $prixBase): static
    {
        $this->prixBase = $prixBase;

        return $this;
    }

    public function getPrixParKg(): ?int
    {
        return $this->prixParKg;
    }

    public function setPrixParKg(int $prixParKg): static
    {
        $this->prixParKg = $prixParKg;

        return $this;
    }
}
