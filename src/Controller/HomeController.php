<?php
// src/Controller/HomeController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        // Si l'utilisateur est déjà connecté, il est redirigé vers la page d'accueil.
        if ($this->getUser()) {
            return $this->redirectToRoute('app_liste_index'); // Redirection vers une page protégée par exemple
        }

        // Si l'utilisateur n'est pas connecté, afficher la page de bienvenue.
        return $this->render('home.html.twig');
    }
}
