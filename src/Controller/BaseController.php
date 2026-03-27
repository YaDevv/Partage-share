<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\ContactType;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\Contact;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\CategorieType;
use App\Entity\Categorie;

final class BaseController extends AbstractController
{
    #[Route('/', name: 'app_accueil')]
    public function index(): Response
    {
        return $this->render('base/index.html.twig', [
        ]);
    }
    #[Route('/contact', name: 'app_contact')]
    public function contact(Request $request, EntityManagerInterface $em): Response
    {
        $contact = new Contact();
        $form = $this->createForm(ContactType::class, $contact);
        if($request->isMethod('POST')){
            $form->handleRequest($request);
            if ($form->isSubmitted()&&$form->isValid()){
                $contact->setDateEnvoi(new \Datetime());
                $em->persist($contact);
                $em->flush();
                $this->addFlash('notice','Message envoyé');
                return $this->redirectToRoute('app_contact');
            }
            }
        return $this->render('base/contact.html.twig', [
        'form' => $form->createView()
        ]);
    }
    #[Route('/apropos', name: 'app_categorie')]
    public function apropos(Request $request, EntityManagerInterface $em): Response
    {
        $Categorie = new Categorie ();
        $form = $this->createForm(CategorieType::class ,$Categorie);
        if($request->isMethod('POST')){
            $form->handleRequest($request);
            if ($form->isSubmitted()&&$form->isValid()){
                $Categorie->setDateEnvoi(new \Datetime());
                $em->persist($Categorie);
                $em->flush();
                $this->addFlash('notice','Message envoyé') ;
                return $this->redirectToRoute('app_categorie');
               
            }
            }
        return $this->render('base/categorie.html.twig', [
            'form' => $form->createView()
        ]);
    }
    #[Route('/mentionslegale', name: 'app_mentionslegale')]
    public function mentionslegale(): Response
    {
        return $this->render('base/mentionslegale.html.twig', [

        ]);
    }
    


}
