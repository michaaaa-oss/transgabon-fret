<?php

namespace App\Controller;

use App\Repository\ExpeditionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class SuiviController extends AbstractController
{
    #[Route('/suivi', name: 'app_suivi', methods: ['GET'])]
    public function recherche(Request $request, ExpeditionRepository $expeditions): Response
    {
        $numero = trim($request->query->getString('numero'));

        return $this->render('suivi/index.html.twig', [
            'numero' => $numero,
            'e' => $numero ? $expeditions->findOneBy(['numeroSuivi' => $numero]) : null,
        ]);
    }

    #[Route('/api/expeditions/{numero}', name: 'api_expedition', methods: ['GET'])]
    public function api(string $numero, ExpeditionRepository $expeditions): JsonResponse
    {
        $e = $expeditions->findOneBy(['numeroSuivi' => $numero]);

        if (!$e) {
            return $this->json(['erreur' => 'Expédition introuvable'], 404);
        }

        $historique = [];
        foreach ($e->getHistoriqueStatuts() as $h) {
            $historique[] = ['statut' => $h->getStatut(), 'date' => $h->getDateChangement()->format('c')];
        }

        // Aucune donnée personnelle dans la réponse
        return $this->json(['numero' => $e->getNumeroSuivi(), 'statut' => $e->getStatut(), 'historique' => $historique]);
    }

    #[Route('/tableau-de-bord', name: 'app_dashboard', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function tableau(ExpeditionRepository $expeditions): Response
    {
        $parStatut = [];
        $parAgence = [];
        foreach ($expeditions->findAll() as $e) {
            $statut = $e->getStatut();
            $agence = $e->getAgence()->getNom();
            $parStatut[$statut] = ($parStatut[$statut] ?? 0) + 1;
            $parAgence[$agence] = ($parAgence[$agence] ?? 0) + 1;
        }

        return $this->render('suivi/dashboard.html.twig', ['parStatut' => $parStatut, 'parAgence' => $parAgence]);
    }
}