<?php

namespace App\DataFixtures;

use App\Entity\Agence;
use App\Entity\Client;
use App\Entity\Expedition;
use App\Entity\HistoriqueStatut;
use App\Entity\Tarif;
use App\Entity\Utilisateur;
use App\Entity\Vehicule;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // Comptes de test
        $comptes = [];
        foreach (['admin' => 'ROLE_ADMIN', 'agent' => 'ROLE_AGENT', 'client' => 'ROLE_CLIENT'] as $nom => $role) {
            $u = new Utilisateur();
            $u->setEmail($nom.'@transgabon.test');
            $u->setNom(ucfirst($nom));
            $u->setRoles([$role]);
            $u->setPassword($this->hasher->hashPassword($u, 'password123'));
            $manager->persist($u);
            $comptes[$nom] = $u;
        }

        $agence = (new Agence())->setNom('Agence Centre')->setVille('Libreville');
        $vehicule = (new Vehicule())->setImmatriculation('TEST-001')->setCapaciteKg(1000);
        $tarif = (new Tarif())->setDestination('Port-Gentil')->setPrixBase(2000)->setPrixParKg(500);
        $client = (new Client())->setNom('Client Test')->setTelephone('000000000')
            ->setAdresse('Libreville')->setUtilisateur($comptes['client']);

        foreach ([$agence, $vehicule, $tarif, $client] as $objet) {
            $manager->persist($objet);
        }

        // Deux expéditions : une sans véhicule, une en transit
        foreach (['TGF-0001' => 'enregistree', 'TGF-0002' => 'en_transit'] as $numero => $statut) {
            $e = (new Expedition())
                ->setNumeroSuivi($numero)
                ->setPoidsKg(20)
                ->setPrix(12000)
                ->setStatut($statut)
                ->setDateCreation(new \DateTimeImmutable())
                ->setClient($client)
                ->setAgence($agence)
                ->setTarif($tarif);

            if ($statut === 'en_transit') {
                $e->setVehicule($vehicule);
            }

            $h = (new HistoriqueStatut())
                ->setStatut($statut)
                ->setDateChangement(new \DateTimeImmutable())
                ->setExpedition($e);

            $manager->persist($e);
            $manager->persist($h);
        }

        $manager->flush();
    }
}