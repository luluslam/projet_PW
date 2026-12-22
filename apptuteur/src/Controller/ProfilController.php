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

class ProfilController extends AbstractController
{

    #[Route('/profils', name: 'profil_index', methods: ['GET'])]
    public function index(ProfilRepository $repo): Response
    {
        return $this->render('profil/index.html.twig', [
            'profils' => $repo->findBy(['actif' => true], ['pseudo' => 'ASC']),
        ]);
    }



    #[Route('/profils/{id<\d+>}', name: 'profil_show', methods: ['GET'])]
    public function show(int $id, ProfilRepository $repo): Response
    {
        $repository = $repo->find($id);
        if (!$repository) {
            throw $this->createNotFoundException('Profil non trouvé');
        }
        return $this->render('profil/show.html.twig', [
            'profil' => $repository,
        ]);
    }



    #[Route('/profils/nouveau', name: 'profil_nouveau', methods: ['GET', 'POST'])]
    public function nouveau(Request $request, ProfilRepository $repo, EntityManagerInterface $em): Response
    {
        $valeurs = [];
        $erreurs = [];

        if ($request->isMethod('POST')) {

            // Vérification du jeton
            if (!$this->isCsrfTokenValid('profil_nouveau', (string) $request->request->get('_token'))) {
                throw $this->createAccessDeniedException('Jeton CSRF invalide');
            }

            $valeurs = [
                'pseudo' => trim((string) $request->request->get('pseudo', '')),
                'dateNaissance' => trim((string) $request->request->get('dateNaissance', '')),
                'ville' => trim((string) $request->request->get('ville', '')),
                'description' => trim((string) $request->request->get('description', '')),
            ];

            // Pseudo
            if ($valeurs['pseudo'] === '') {
                $erreurs[] = 'Le pseudo est obligatoire.';
            } elseif (mb_strlen($valeurs['pseudo']) > 50) {
                $erreurs[] = 'Le pseudo ne doit pas dépasser 50 caractères.';
            }

            // Ville
            if ($valeurs['ville'] === '') {
                $erreurs[] = 'La ville est obligatoire.';
            } elseif (mb_strlen($valeurs['ville']) > 100) {
                $erreurs[] = 'La ville ne doit pas dépasser 100 caractères.';
            }

            // Description non vide
            if ($valeurs['description'] === '') {
                $erreurs[] = 'La présentation est obligatoire.';
            }

            // Date de naissance et âge (vérifier que les infos sont correctes et cohérentes)
            $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['dateNaissance']);

            if ($date === false || $date->format('Y-m-d') !== $valeurs['dateNaissance']) {
                $erreurs[] = 'La date de naissance est invalide.';
            } else {
                $aujourdhui = new \DateTimeImmutable('today');

                if ($date > $aujourdhui) {
                    $erreurs[] = 'La date de naissance ne peut pas être dans le futur.';
                } elseif ($date > $aujourdhui->modify('-18 years')) {
                    $erreurs[] = 'Il faut avoir au moins 18 ans.';
                }
            }

            if (count($erreurs) === 0) {
                $profil = new Profil();  // nouveau profil
                $profil->setPseudo($valeurs['pseudo']);
                $profil->setDateNaissance($date);
                $profil->setVille($valeurs['ville']);
                $profil->setDescription($valeurs['description']);

                $em->persist($profil);
                $em->flush();

                $this->addFlash('success', sprintf('Le profil a bien été créé.', $profil->getPseudo()));

                // Redirection vers la page du profil
                return $this->redirectToRoute('profil_show', ['id' => $profil->getId()]);
            }
        }

        return $this->render('profil/formulaire.html.twig', [
            'titre' => 'Nouveau profil',
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'action' => 'profil_nouveau',
            'parametres' => [],
            'token_id' => 'profil_nouveau',
        ]);
    }
}