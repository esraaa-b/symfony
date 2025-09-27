<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DefaultcontrollerController extends AbstractController
{
    #[Route('/defaultcontroller', name: 'app_defaultcontroller')]
    public function index(): Response
    {
        return $this->render('defaultcontroller/index.html.twig', [
            'controller_name' => 'DefaultcontrollerController',
        ]);
    }
        #[Route(path: '/bonjour',name:'bonjour')]
public function bonjour(): Response {
    return new Response ( "Bonjour mes étudiants");
}
}
