<?php
namespace App\Controller;

use App\Service\TuteurProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use App\Entity\Coeur;
use App\Repository\CoeurRepository;
use App\Repository\ProfilRepository;
use Doctrine\ORM\EntityManagerInterface;

class CoeurController extends AbstractController
{

    #[Route('/profils/{id<\d+>}/coeur', name: 'coeur_envoyer', methods: ['POST'])]
    public function envoyer(int $id, Request $request, ProfilRepository $profilRepo, CoeurRepository $coeurRepo, EntityManagerInterface $em): Response
    {
        // Vérifier le jeton
        if (!$this->isCsrfTokenValid('coeur_envoyer_' . $id, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        // Sans profil courant
        $emetteurId = $request->getSession()->get('profil_id');
        if ($emetteurId) {
            $emetteur = $profilRepo->find($emetteurId);
        } else {
            $emetteur = null;
        }

        if (!$emetteur || !$emetteur->isActif()) {
            $this->addFlash('error', 'Choisissez d\'abord un profil');
            return $this->redirectToRoute('demo_connexion');
        }

        // Charger le destinataire avec find() : s'il est absent, erreur 404
        $destinataire = $profilRepo->find($id);
        if (!$destinataire || !$destinataire->isActif()) {
            throw $this->createNotFoundException('Profil introuvable.');
        }

        // Refuser un coeur envoyé à soi-même
        if ($destinataire->getId() == $emetteur->getId()) {
            $this->addFlash('error', 'Vous ne pouvez pas vous envoyer un cœur à vous-même.');
            return $this->redirectToRoute('profil_show', ['id' => $id]);
        }

        // Refuser un coeur déjà envoyé
        $existant = $coeurRepo->findOneBy([
            'emetteur' => $emetteur,
            'destinataire' => $destinataire,
        ]);

        if ($existant) {
            $this->addFlash('error', 'Vous avez déjà envoyé un cœur à ce profil.');  // Message flash
            return $this->redirectToRoute('profil_show', ['id' => $id]);
        }

        // Créer le coeur, persist et flush 
        $coeur = new Coeur();
        $coeur->setEmetteur($emetteur);
        $coeur->setDestinataire($destinataire);
        $em->persist($coeur);
        $em->flush();

        // Vérifier si le coeur inverse (des deux cotes) existe déjà
        $inverse = $coeurRepo->findOneBy([
            'emetteur' => $destinataire,
            'destinataire' => $emetteur,
        ]);

        if ($inverse) {
            $this->addFlash('success', 'C\'est un match avec ' . $destinataire->getPseudo() . ' !');
        } else {
            $this->addFlash('success', 'Coeur envoyé');
        }

        // Rediriger vers la fiche profil_show
        return $this->redirectToRoute('profil_show', ['id' => $id]);
    }
}