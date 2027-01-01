<?php

namespace App\Entity;

use App\Repository\VehiculeRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: VehiculeRepository::class)]
#[UniqueEntity(fields: ['immatriculation'], message: 'Cette immatriculation existe déjà.')]
class Vehicule
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Assert\NotBlank(message: "L'immatriculation est obligatoire.")]
    #[Assert\Length(max: 255)]
    private ?string $immatriculation = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La capacité est obligatoire.')]
    #[Assert\Positive(message: 'La capacité doit être positive.')]
    private ?int $capaciteKg = null;

    public function getId(): ?int { return $this->id; }

    public function getImmatriculation(): ?string { return $this->immatriculation; }
    public function setImmatriculation(?string $immatriculation): static { $this->immatriculation = $immatriculation; return $this; }

    public function getCapaciteKg(): ?int { return $this->capaciteKg; }
    public function setCapaciteKg(?int $capaciteKg): static { $this->capaciteKg = $capaciteKg; return $this; }
}