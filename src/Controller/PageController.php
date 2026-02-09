<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PageController extends AbstractController
{
    #[Route('/about', name: 'app_about', methods: ['GET'])]
    public function about(): Response
    {
        return $this->render('front/page/about.html.twig');
    }

    #[Route('/contact', name: 'app_contact', methods: ['GET'])]
    public function contact(): Response
    {
        return $this->render('front/page/contact.html.twig');
    }

    #[Route('/profil', name: 'app_profil', methods: ['GET'])]
    public function profil(): Response
    {
        return $this->render('front/page/profil.html.twig');
    }

    #[Route('/journee-alimentaire', name: 'app_journee_alimentaire', methods: ['GET'])]
    public function journeeAlimentaire(): Response
    {
        return $this->render('front/page/journee_alimentaire.html.twig');
    }

    #[Route('/repas', name: 'app_repas', methods: ['GET'])]
    public function repas(): Response
    {
        return $this->render('front/page/repas.html.twig');
    }

    #[Route('/evenements', name: 'app_evenements', methods: ['GET'])]
    public function evenements(): Response
    {
        return $this->render('front/page/evenements.html.twig');
    }

    #[Route('/offres', name: 'app_offres', methods: ['GET'])]
    public function offres(): Response
    {
        return $this->render('front/page/offres.html.twig');
    }

    #[Route('/sommeil', name: 'app_sommeil', methods: ['GET'])]
    public function sommeil(): Response
    {
        return $this->render('front/page/sommeil.html.twig');
    }

    #[Route('/bien-etre', name: 'app_bien_etre', methods: ['GET'])]
    public function bienEtre(): Response
    {
        return $this->render('front/page/bien_etre.html.twig');
    }

    #[Route('/blog/publications', name: 'app_blog_publications', methods: ['GET'])]
    public function blogPublications(): Response
    {
        return $this->render('front/page/blog_publications.html.twig');
    }

    #[Route('/blog/commentaires', name: 'app_blog_commentaires', methods: ['GET'])]
    public function blogCommentaires(): Response
    {
        return $this->render('front/page/blog_commentaires.html.twig');
    }
}
