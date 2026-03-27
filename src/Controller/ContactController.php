<?php

namespace App\Controller;

use App\Repository\ContactRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class ContactController extends AbstractController
{
    #[Route('/mod-liste-contacts', name: 'app_liste-contacts')]
    public function index(ContactRepository $contactRepository): Response
    {
        $contact = $contactRepository->findAll();
        return $this->render('contact/liste-contacts.html.twig', [
            'contact' => $contact,

        ]);
    }
   

}
