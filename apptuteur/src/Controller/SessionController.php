<?php
// src/Controller/MainController.php
namespace App\Controller;

use App\Entity\Profil;
use App\Repository\ProfilRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SessionController extends AbstractController
{

    // Liste des profils actifs, chacun avec un bouton « Utiliser ce profil »
    #[Route('/demo/connexion', name: 'demo_connexion', methods: ['GET'])]
    public function demoConnexion(ProfilRepository $repo): Response
    {
        $profils = $repo->findBy(['actif' => true], ['pseudo' => 'ASC']);

        return $this->render('demo/connexion.html.twig', [
            'profils' => $profils,
        ]);
    }



    // Enregistre le profil choisi en session
    #[Route('/demo/connexion/{id<\d+>}', name: 'demo_choisir', methods: ['POST'])]
    public function choisir(int $id, Request $request, ProfilRepository $repo): Response
    {

        // On vérifie le jeton
        if (!$this->isCsrfTokenValid('demo_choisir', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide');
        }

        $profil = $repo->find($id);
        if (!$profil || !$profil->isActif()) {
            throw $this->createNotFoundException('Profil introuvable');
        }

        $session = $request->getSession();
        $session->set('profil_id', $profil->getId());
        $session->set('profil_pseudo', $profil->getPseudo());
        $this->addFlash('success', 'Vous naviguez en tant que ' . $profil->getPseudo() . '.');  // Message flash
        return $this->redirectToRoute('profil_index');
    }



    // Vide la session puis revient à la liste
    #[Route('/demo/deconnexion', name: 'demo_deconnexion', methods: ['POST'])]
    public function demoDeconnexion(Request $request): Response
    {
        // Si le jeton est invalide on peut pas continuer
        if (!$this->isCsrfTokenValid('demo_deconnexion', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide');
        }

        // On utilise ->remove() pour se déconnecter
        $session = $request->getSession();
        $session->remove('profil_id');
        $session->remove('profil_pseudo');

        // Message flash et retour à la liste
        $this->addFlash('success', 'Vous vous êtes déconnecté.');

        return $this->redirectToRoute('demo_connexion');
    }



    private function profilCourant(Request $request, ProfilRepository $repo): ?Profil
    {
        $id = $request->getSession()->get('profil_id');
        $profil = $id ? $repo->find($id) : null;
        return ($profil && $profil->isActif()) ? $profil : null;
    }
}