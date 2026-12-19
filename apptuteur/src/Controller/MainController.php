<?php
// src/Controller/MainController.php
namespace App\Controller;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;



// Rajout dans le fichier
use Symfony\Component\HttpFoundation\Request;
class MainController extends AbstractController
{
    #[Route('/index')]
    public function index(Request $request): Response
    {
        return new Response(
            '<html><body>Votre première page</body></html>'
        );
    }



    #[Route('/bonjour/{nom}', name: 'bonjour', defaults: ['nom' => 'Inconnu'])]
    public function indexbis(string $nom): Response
    {
        return $this->render('main/bonjour.html.twig', [
            'nom' => $nom,
        ]);
    }

    

    /*
        // Nouvelle route
        #[Route('/bonjour/{nom}', requirements:['nom' => '[A-Za-z]+'])]  // Pour entrer des lettres seulement
        public function indexbis($nom): Response
        {
            $request = Request::createFromGlobals();
            //$nom = $request->query->get('nom', 'Inconnu');

            return new Response('<html><body>Bonjour ' . $nom . '</body></html>');
        }
    */



    // La première ligne route peut être remplacée par ce qui est écrit dans routes.yaml
    //#[Route('/calcul/{nombre}', requirements:['nombre' => '^[1-9][0-9]?$|^100$'])]
    public function indexter($nombre): Response
    {
        $request = Request::createFromGlobals();

        return new Response('<html><body>Numéro ' . $nombre . '</body></html>');
    }
}