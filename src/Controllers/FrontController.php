<?php

namespace KTK\Controllers;

use KTK\Core\Controller;
use KTK\Models\Project;
use KTK\Models\Service;
use KTK\Models\Post;
use KTK\Models\About;

class FrontController extends Controller
{

    public function home()
    {
        $projectModel = new Project();

        $this->render('front/home.html.twig', [
            'current_page' => 'home',
            'featured_projects' => array_slice($projectModel->getAllPublished(), 0, 4) // Les 4 premiers
        ]);
    }

    public function expertises()
    {
        // En attente d'implémentation complète des données
        $this->render('front/expertises.html.twig', [
            'current_page' => 'expertises'
        ]);
    }

    public function studio()
    {
        $projectModel = new Project();

        $this->render('front/studio.html.twig', [
            'current_page' => 'studio',
            'projects' => $projectModel->getAllPublished(),
            'categories' => $projectModel->getCategories()
        ]);
    }

    public function studioDetail(string $slug)
    {
        $projectModel = new Project();
        $project = $projectModel->getBySlug($slug);

        if (!$project) {
            header("HTTP/1.0 404 Not Found");
            echo "Projet introuvable.";
            exit;
        // TODO: Rediriger vers page 404
        }

        $this->render('front/studio_detail.html.twig', [
            'current_page' => 'studio',
            'project' => $project
        ]);
    }

    public function blog()
    {
        // Mode démo/structure pour le blog
        $this->render('front/blog.html.twig', [
            'current_page' => 'blog',
            'posts' => [] // Bientôt branché au model Post
        ]);
    }

    public function about()
    {
        $aboutModel = new About();

        $this->render('front/about.html.twig', [
            'current_page' => 'about',
            'about' => $aboutModel->getInfo()
        ]);
    }

    public function contact()
    {
        // Traitement du formulaire à faire plus tard
        $this->render('front/contact.html.twig', [
            'current_page' => 'contact'
        ]);
    }
}
