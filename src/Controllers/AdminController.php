<?php

namespace KTK\Controllers;

use KTK\Core\Controller;
use KTK\Core\Auth;
use KTK\Models\Project;

class AdminController extends Controller
{

    public function __construct()
    {
        parent::__construct();
    // Le dashboard et ses sous-pages nécessitent d'être connecté
    // Le login gère sa propre vérification dans la méthode
    }

    public function login()
    {
        if (Auth::check()) {
            $this->redirect('/admin');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
            $password = $_POST['password'] ?? '';

            if (Auth::login($username, $password)) {
                $this->redirect('/admin');
            }
            else {
                $error = "Identifiants incorrects.";
            }
        }

        $this->render('admin/login.html.twig', [
            'error' => $error
        ]);
    }

    public function logout()
    {
        Auth::logout();
        $this->redirect('/admin/login');
    }

    public function dashboard()
    {
        Auth::requireLogin();

        $projectModel = new Project();
        $projectsParams = [
            'total_projects' => count($projectModel->getAllPublished()) // Simplifié pour le moment
        ];

        $this->render('admin/dashboard.html.twig', $projectsParams);
    }
}
