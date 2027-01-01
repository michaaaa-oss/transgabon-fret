<?php

namespace App\Service;

use App\Entity\Tarif;
use App\Entity\Vehicule;

class TarificationService
{
    // Prix = prix de base de la destination + poids x prix par kg
    public function calculerPrix(Tarif $tarif, int $poidsKg): int
    {
        if ($poidsKg <= 0) {
            throw new \DomainException('Le poids doit être positif.');
        }

        return $tarif->getPrixBase() + $poidsKg * $tarif->getPrixParKg();
    }

    // Refuse un chargement qui dépasse la capacité du véhicule
    public function verifierCapacite(Vehicule $vehicule, int $poidsDejaCharge, int $poidsKg): void
    {
        if ($poidsDejaCharge + $poidsKg > $vehicule->getCapaciteKg()) {
            throw new \DomainException('Capacité du véhicule dépassée.');
        }
    }
}