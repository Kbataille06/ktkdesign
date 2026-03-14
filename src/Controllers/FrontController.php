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
            'featured_projects' => $projectModel->getFeatured(3) // 3 projets mis en avant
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
        $sessionSuccess = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $messageContent = trim($_POST['message'] ?? '');

            if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $messageContent !== '') {
                // 1. Enregistrement en base de données
                require_once __DIR__ . '/../Models/Message.php';
                \KTK\Models\Message::create($name, $email, $messageContent);

                // 2. Envoi de l'email à l'administrateur
                $aboutModel = new About();
                $aboutInfo = $aboutModel->getInfo();
                $to = $aboutInfo['contact_email'] ?? 'contact@ktk-designed.com';

                $subject = "Nouvelle transmission sur ktk-designed.com - de: $name";
                $headers = "From: webmaster@ktk-designed.com\r\n";
                $headers .= "Reply-To: $email\r\n";
                $headers .= "X-Mailer: PHP/" . phpversion();

                $mailBody = "Identifiant: $name\n";
                $mailBody .= "Fréquence (Email): $email\n\n";
                $mailBody .= "Transmission Data:\n$messageContent\n";

                @mail($to, $subject, $mailBody, $headers);

                // 3. Message flash
                $_SESSION['success_toast'] = "TRANSMISSION RÉUSSIE. L'AGENT A BIEN REÇU VOS DONNÉES.";
                header("Location: /contact");
                exit;
            }
        }

        // Récupérer le message success (Flash message)
        if (isset($_SESSION['success_toast'])) {
            $sessionSuccess = $_SESSION['success_toast'];
            unset($_SESSION['success_toast']);
        }

        $this->render('front/contact.html.twig', [
            'current_page' => 'contact',
            'session_success' => $sessionSuccess
        ]);
    }
}
