<?php

namespace App\Tests\Service;

use App\Entity\Tarif;
use App\Entity\Vehicule;
use App\Service\TarificationService;
use PHPUnit\Framework\TestCase;

class TarificationServiceTest extends TestCase
{
    private function tarif(): Tarif
    {
        return (new Tarif())->setDestination('Port-Gentil')->setPrixBase(2000)->setPrixParKg(500);
    }

    public function testCalculDuPrix(): void
    {
        $this->assertSame(12000, (new TarificationService())->calculerPrix($this->tarif(), 20));
    }

    public function testPoidsNulRefuse(): void
    {
        $this->expectException(\DomainException::class);
        (new TarificationService())->calculerPrix($this->tarif(), 0);
    }

    public function testChargementEgalALaCapaciteAccepte(): void
    {
        $vehicule = (new Vehicule())->setCapaciteKg(1000);
        (new TarificationService())->verifierCapacite($vehicule, 900, 100);
        $this->expectNotToPerformAssertions();
    }

    public function testDepassementDeCapaciteRefuse(): void
    {
        $vehicule = (new Vehicule())->setCapaciteKg(1000);
        $this->expectException(\DomainException::class);
        (new TarificationService())->verifierCapacite($vehicule, 900, 101);
    }
        public function testPoidsNegatifRefuse(): void
    {
        $this->expectException(\DomainException::class);
        (new TarificationService())->calculerPrix($this->tarif(), -5);
    }
}