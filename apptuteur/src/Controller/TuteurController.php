<?php
namespace App\Controller;

use App\Service\TuteurProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TuteurController extends AbstractController
{
    #[Route('/tuteurs', name: 'tuteur_index', methods: ['GET'])]
    public function index(TuteurProvider $provider, Request $request): Response
    {
        $colonnesTriables = ['nom', 'entreprise', 'nb_etudiants'];

        $sort = $request->query->get('sort');
        if (!in_array($sort, $colonnesTriables, true)) {
            $sort = null;
        }

        $dir = $request->query->get('dir', 'asc');
        if (!in_array($dir, ['asc', 'desc'], true)) {
            $dir = 'asc';
        }

        $tuteurs = $provider->findAll();

        if ($sort !== null) {
            usort($tuteurs, function ($a, $b) use ($sort) {
                if ($sort === 'nb_etudiants') {
                    return count($a['etudiants']) <=> count($b['etudiants']);
                }
                return $a[$sort] <=> $b[$sort];
            });

            if ($dir === 'desc') {
                $tuteurs = array_reverse($tuteurs);
            }
        }

        return $this->render('tuteur/index.html.twig', [
            'tuteurs' => $tuteurs,
            'sort'    => $sort,
            'dir'     => $dir,
            'vue'     => $request->query->get('vue'),
            'competences' => TuteurProvider::COMPETENCES,
        ]);
    }

    #[Route('/tuteurs/{id<\d+>}', name: 'tuteur_show', methods: ['GET'])]
    public function show(int $id, TuteurProvider $provider): Response
    {
        $tuteur = $provider->find($id);

        if ($tuteur === null) {
            throw $this->createNotFoundException('Tuteur introuvable');
        }

        return $this->render('tuteur/show.html.twig', [
            'tuteur' => $tuteur,
            'competences' => TuteurProvider::COMPETENCES,
        ]);
    }
}