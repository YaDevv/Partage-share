<?php
namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\UserRepository;
class UserController extends AbstractController
{
 #[Route('/liste-users', name: 'app_liste_users')]
 public function listeUsers(UserRepository $userRepository): Response
 {
 $users = $userRepository->findAll();
 return $this->render('user/liste-users.html.twig', [
 'users' => $users
 ]);
 }
 #[Route('/profil', name: 'app_profil')]
 public function profil(): Response
 {
     return $this->render('user/profil.html.twig');
 }
}
