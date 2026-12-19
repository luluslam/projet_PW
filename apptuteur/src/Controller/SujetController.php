<?php
namespace App\Controller;

use App\Service\TuteurProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SujetController extends AbstractController
{
    #[Route('/sujets', name: 'sujet_index', methods: ['GET'])]
    public function index(SujetProvider $provider, Request $request): Response
    {

    }
}