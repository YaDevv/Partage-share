<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\FichierType;
use Symfony\Component\HttpFoundation\Request;

final class FichierController extends AbstractController
{
    #[Route('/fichier', name: 'app_ajout_fichier')]
    public function index(Request $request): Response
    {
        $form = $this->createForm(FichierType::class);

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
    }
        return $this->render('fichier/ajout-fichier.html.twig', [
            'controller_name' => 'FichierController',
            'form' => $form->createView(),
        ]);
    }
}
