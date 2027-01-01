<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\UtilisateurType;
use App\Repository\UtilisateurRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/utilisateur')]
#[IsGranted('ROLE_ADMIN')]
final class UtilisateurController extends AbstractController
{
    #[Route('', name: 'app_utilisateur_index', methods: ['GET'])]
    public function index(UtilisateurRepository $repo): Response
    {
        return $this->render('utilisateur/index.html.twig', ['utilisateurs' => $repo->findAll()]);
    }

    #[Route('/new', name: 'app_utilisateur_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        return $this->formulaire(new Utilisateur(), $request, $em, $hasher, true);
    }

    #[Route('/{id}/edit', name: 'app_utilisateur_edit', methods: ['GET', 'POST'])]
    public function edit(Utilisateur $u, Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        return $this->formulaire($u, $request, $em, $hasher, false);
    }

    #[Route('/{id}/delete', name: 'app_utilisateur_delete', methods: ['POST'])]
    public function delete(Utilisateur $u, Request $request, EntityManagerInterface $em): Response
    {
        if ($u !== $this->getUser() && $this->isCsrfTokenValid('delete'.$u->getId(), $request->request->getString('_token'))) {
            try {
                $em->remove($u);
                $em->flush();
            } catch (ForeignKeyConstraintViolationException) {
                $this->addFlash('erreur', 'Ce compte est lié à un client.');
            }
        }

        return $this->redirectToRoute('app_utilisateur_index');
    }

    private function formulaire(Utilisateur $u, Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher, bool $creation): Response
    {
        $form = $this->createForm(UtilisateurType::class, $u, ['creation' => $creation]);
        if (!$creation && !$request->isMethod('POST')) {
            $form->get('role')->setData($u->getRoles()[0]);
        }
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $u->setRoles([$form->get('role')->getData()]);
            if ($mdp = $form->get('motDePasse')->getData()) {
                $u->setPassword($hasher->hashPassword($u, $mdp));
            }
            $em->persist($u);
            $em->flush();

            return $this->redirectToRoute('app_utilisateur_index');
        }

        return $this->render('utilisateur/form.html.twig', ['form' => $form]);
    }
}