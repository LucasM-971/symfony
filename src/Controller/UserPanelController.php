<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\User;

class UserPanelController extends AbstractController
{

    #[Route('/compte', name: 'app_user_panel')]
    public function index(Request $request): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        return $this->render('user_panel/panel.html.twig');
    }

    #[Route('/compte/modifier', name: 'app_user_panel_edit', methods: ['POST'])]
    public function edit(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
    ): RedirectResponse {
        $this->denyAccessUnlessGranted('ROLE_USER');

        if (!$this->isCsrfTokenValid('user_panel_edit', (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invalide.');
            return $this->redirectToRoute('app_user_panel');
        }

        /** @var User $user */
        $user = $this->getUser();

        $email = trim((string) $request->request->get('email'));
        $nom = trim((string) $request->request->get('nom'));
        $plainPassword = (string) $request->request->get('plainPassword');

        if ($email !== '') {
            $user->setEmail($email);
        }
        if ($nom !== '') {
            $user->setNom($nom);
        }
        if ($plainPassword !== '') {
            $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));
        }

        $entityManager->flush();
        $this->addFlash('success', 'Profil mis à jour.');

        return $this->redirectToRoute('app_user_panel');
    }

    #[Route('/compte/supprimer', name: 'app_user_panel_delete', methods: ['POST'])]
    public function delete(Request $request, EntityManagerInterface $entityManager): RedirectResponse
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        if (!$this->isCsrfTokenValid('user_panel_delete', (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invalide.');
            return $this->redirectToRoute('app_user_panel');
        }

        /** @var User $user */
        $user = $this->getUser();

        // logout + invalidation session
        $request->getSession()->invalidate();

        $entityManager->remove($user);
        $entityManager->flush();

        $this->addFlash('success', 'Compte supprimé.');

        // On renvoie vers accueil; l'utilisateur n'existe plus
        return $this->redirectToRoute('app_home');
    }
}