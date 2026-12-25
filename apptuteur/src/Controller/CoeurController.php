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

    // Pour envoyer un coeur à un profil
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
            $this->addFlash('error', 'Vous ne pouvez pas vous envoyer un coeur à vous-même.');
            return $this->redirectToRoute('profil_show', ['id' => $id]);
        }

        // Refuser un coeur déjà envoyé
        $existant = $coeurRepo->findOneBy([
            'emetteur' => $emetteur,
            'destinataire' => $destinataire,
        ]);

        if ($existant) {
            $this->addFlash('error', 'Vous avez déjà envoyé un coeur à ce profil.');  // Message flash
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



    // Pour afficher les coeurs envoyés et reçus pour le profil
    #[Route('/mes-coeurs', name: 'coeur_mes_coeurs', methods: ['GET'])]
    public function mesCoeurs(Request $request, ProfilRepository $profilRepo, CoeurRepository $coeurRepo): Response
    {
        // Sans profil, on redirige vers la connexion
        $profilId = $request->getSession()->get('profil_id');
        $moi = $profilId ? $profilRepo->find($profilId) : null;
        if (!$moi || !$moi->isActif()) {
            $this->addFlash('error', 'Choisissez d\'abord un profil');
            return $this->redirectToRoute('demo_connexion');
        }

        // Récupérer les coeurs envoyés
        $envoyes = $coeurRepo->findBy(['emetteur' => $moi], ['dateEnvoi' => 'DESC']);

        // Récupérer les coeurs reçus
        $recus = $coeurRepo->findBy(['destinataire' => $moi], ['dateEnvoi' => 'DESC']);

        // Pour récupérer les matchs
        $matchs = $coeurRepo->findMatchs($moi);

        return $this->render('coeur/mes_coeurs.html.twig', [
            'matchs' => $matchs,
            'envoyes' => $envoyes,
            'recus' => $recus,
        ]);
    }



    // Pour retirer un coeur qu'on aurait envoyé
    #[Route('/coeurs/{id<\d+>}/retirer', name: 'coeur_retirer', methods: ['POST'])]
    public function retirer(int $id, Request $request, CoeurRepository $coeurRepo, EntityManagerInterface $em): Response
    {
        // Vérifier le jeton CSRF
        if (!$this->isCsrfTokenValid('coeur_retirer_' . $id, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        // Sans profil courant, on redirige vers la connexion
        $profilId = $request->getSession()->get('profil_id');
        if (!$profilId) {
            $this->addFlash('error', 'Choisissez d\'abord un profil');
            return $this->redirectToRoute('demo_connexion');
        }

        // Charger le coeur : s'il est absent, erreur 404
        $coeur = $coeurRepo->find($id);
        if (!$coeur) {
            throw $this->createNotFoundException('Coeur introuvable.');
        }

        // S'il n'a pas été envoyé par le profil courant, erreur 403
        if ($coeur->getEmetteur()->getId() != $profilId) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas retirer ce coeur.');
        }

        // 3. Supprimer, message flash et redirection
        $em->remove($coeur);
        $em->flush();
        $this->addFlash('success', 'Coeur retiré.');

        return $this->redirectToRoute('coeur_mes_coeurs');
    }
}