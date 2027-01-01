<?php

namespace App\Controller;

use App\Entity\Expedition;
use App\Entity\HistoriqueStatut;
use App\Entity\Vehicule;
use App\Form\ExpeditionType;
use App\Repository\ClientRepository;
use App\Repository\ExpeditionRepository;
use App\Repository\VehiculeRepository;
use App\Service\TarificationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/expedition')]
#[IsGranted('ROLE_USER')]
final class ExpeditionController extends AbstractController
{
    private const SUIVANT = ['enregistree' => 'en_transit', 'en_transit' => 'arrivee', 'arrivee' => 'livree'];

    public function __construct(
        private EntityManagerInterface $em,
        private ExpeditionRepository $expeditions,
        private TarificationService $tarification,
    ) {
    }

    #[Route('', name: 'app_expedition_index', methods: ['GET'])]
    public function index(ClientRepository $clients): Response
    {
        if ($this->isGranted('ROLE_ADMIN') || $this->isGranted('ROLE_AGENT')) {
            $liste = $this->expeditions->findAll();
        } else {
            $liste = $this->expeditions->findBy(['client' => $clients->findOneBy(['utilisateur' => $this->getUser()])]);
        }

        return $this->render('expedition/index.html.twig', ['expeditions' => $liste]);
    }

    #[Route('/new', name: 'app_expedition_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_AGENT')]
    public function new(Request $request): Response
    {
        $e = new Expedition();
        $form = $this->createForm(ExpeditionType::class, $e);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                if ($e->getVehicule()) {
                    $this->controlerCharge($e->getVehicule(), $e);
                }

                $e->setNumeroSuivi('TGF-'.strtoupper(bin2hex(random_bytes(4))));
                $e->setPrix($this->tarification->calculerPrix($e->getTarif(), $e->getPoidsKg()));
                $e->setDateCreation(new \DateTimeImmutable());
                $this->changerStatut($e, 'enregistree');

                return $this->redirectToRoute('app_expedition_show', ['id' => $e->getId()]);
            } catch (\DomainException $ex) {
                $form->get('vehicule')->addError(new FormError($ex->getMessage()));
            }
        }

        return $this->render('expedition/new.html.twig', ['form' => $form]);
    }

    #[Route('/{id}', name: 'app_expedition_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Expedition $expedition, VehiculeRepository $vehicules): Response
    {
        if (!$this->isGranted('ROLE_ADMIN') && !$this->isGranted('ROLE_AGENT')
            && $expedition->getClient()->getUtilisateur() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('expedition/show.html.twig', [
            'e' => $expedition,
            'vehicules' => $vehicules->findAll(),
            'suivant' => self::SUIVANT[$expedition->getStatut()] ?? null,
        ]);
    }

    #[Route('/{id}/vehicule', name: 'app_expedition_vehicule', methods: ['POST'])]
    #[IsGranted('ROLE_AGENT')]
    public function vehicule(Expedition $expedition, Request $request, VehiculeRepository $vehicules): Response
    {
        $v = $vehicules->find($request->request->getInt('vehicule'));

        if ($v && $expedition->getStatut() === 'enregistree'
            && $this->isCsrfTokenValid('vehicule'.$expedition->getId(), $request->request->getString('_token'))) {
            try {
                $this->controlerCharge($v, $expedition);
                $expedition->setVehicule($v);
                $this->em->flush();
            } catch (\DomainException $ex) {
                $this->addFlash('erreur', $ex->getMessage());
            }
        }

        return $this->redirectToRoute('app_expedition_show', ['id' => $expedition->getId()]);
    }

    #[Route('/{id}/statut', name: 'app_expedition_statut', methods: ['POST'])]
    #[IsGranted('ROLE_AGENT')]
    public function statut(Expedition $expedition, Request $request): Response
    {
        $suivant = self::SUIVANT[$expedition->getStatut()] ?? null;

        if ($suivant && $this->isCsrfTokenValid('statut'.$expedition->getId(), $request->request->getString('_token'))) {
            if ($suivant === 'en_transit' && !$expedition->getVehicule()) {
                $this->addFlash('erreur', 'Affectez d’abord un véhicule.');
            } else {
                $this->changerStatut($expedition, $suivant);
            }
        }

        return $this->redirectToRoute('app_expedition_show', ['id' => $expedition->getId()]);
    }

    private function changerStatut(Expedition $e, string $statut): void
    {
        $e->setStatut($statut);
        $h = (new HistoriqueStatut())->setStatut($statut)
            ->setDateChangement(new \DateTimeImmutable())->setExpedition($e);
        $this->em->persist($e);
        $this->em->persist($h);
        $this->em->flush();
    }

    // Additionne les colis pas encore arrivés dans ce véhicule
    private function controlerCharge(Vehicule $v, Expedition $nouvelle): void
    {
        $charge = 0;
        foreach ($this->expeditions->findBy(['vehicule' => $v, 'statut' => ['enregistree', 'en_transit']]) as $autre) {
            if ($autre->getId() !== $nouvelle->getId()) {
                $charge += $autre->getPoidsKg();
            }
        }
        $this->tarification->verifierCapacite($v, $charge, $nouvelle->getPoidsKg());
    }
}