<?php

namespace KTK\Controllers;

use KTK\Core\Controller;
use KTK\Core\Auth;
use KTK\Models\Project;

class AdminPortfolioController extends Controller
{
    private $projectModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
        $this->projectModel = new Project();
    }

    /**
     * Liste des projets
     */
    public function index()
    {
        // On récupère via le modèle (à adapter selon les méthodes existantes ou on fera direct DB)
        // Par défaut on supposera getAll() sur le modèle, sinon on ajustera après inspection
        $projects = $this->projectModel->getAllAdmin();

        $this->render('admin/portfolio/index.html.twig', [
            'projects' => $projects,
            'current_page' => 'portfolio'
        ]);
    }

    /**
     * Formulaire d'ajout
     */
    public function add()
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->extractPostData();
            $data['cover_image'] = $this->handleUpload();

            if ($this->projectModel->create($data)) {
                $this->redirect('/admin/portfolio');
            }
            else {
                $error = "Erreur lors de la création du projet.";
            }
        }

        $this->render('admin/portfolio/form.html.twig', [
            'project' => null,
            'current_page' => 'portfolio',
            'error' => $error
        ]);
    }

    /**
     * Formulaire d'édition
     */
    public function edit(int $id)
    {
        $project = $this->projectModel->getById($id);
        if (!$project) {
            $this->redirect('/admin/portfolio');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->extractPostData();

            $newImage = $this->handleUpload();
            if ($newImage) {
                $data['cover_image'] = $newImage;
            }
            else {
                $data['cover_image'] = $project['cover_image']; // Conserver l'ancienne image
            }

            if ($this->projectModel->update($id, $data)) {
                $this->redirect('/admin/portfolio');
            }
            else {
                $error = "Erreur lors de la mise à jour.";
            }
        }

        $this->render('admin/portfolio/form.html.twig', [
            'project' => $project,
            'current_page' => 'portfolio',
            'error' => $error
        ]);
    }

    /**
     * Toggle Featured Statut (Home Page)
     */
    public function toggleFeatured(int $id)
    {
        $project = $this->projectModel->getById($id);
        if ($project) {
            $newState = $project['is_featured'] ? 0 : 1;
            // Si on active, vérifier qu'il n'y en a pas déjà 3 (facultatif, géré par LIMIT 3 sur la home en vrai, mais on peut forcer 3 max).
            $this->projectModel->updateFeaturedStatus($id, $newState);
        }
        $this->redirect('/admin/portfolio');
    }

    /**
     * Quick Toggle Publish
     */
    public function togglePublish(int $id)
    {
        $project = $this->projectModel->getById($id);
        if ($project) {
            $newState = $project['is_published'] ? 0 : 1;
            $this->projectModel->updatePublishStatus($id, $newState);
        }
        $this->redirect('/admin/portfolio');
    }

    /**
     * Supprimer un projet
     */
    public function delete(int $id)
    {
        $this->projectModel->delete($id);
        $this->redirect('/admin/portfolio');
    }

    /**
     * Méthodes utilitaires
     */
    private function extractPostData(): array
    {
        // Génération automatique du slug si non fourni
        $title = $_POST['title'] ?? '';
        $slug = $_POST['slug'] ?? '';
        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        }

        return [
            'title' => $title,
            'slug' => $slug,
            'description' => $_POST['description'] ?? '',
            'category' => $_POST['category'] ?? '',
            'client_name' => $_POST['client_name'] ?? '',
            'display_order' => (int)($_POST['display_order'] ?? 0),
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        ];
    }

    private function handleUpload(): ?string
    {
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/projects/';

            // Sécurité
            $fileInfo = pathinfo($_FILES['cover_image']['name']);
            $extension = strtolower($fileInfo['extension']);
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

            if (in_array($extension, $allowedExtensions)) {
                $newFileName = uniqid('proj_') . '.' . $extension;
                $targetFile = $uploadDir . $newFileName;

                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $targetFile)) {
                    return '/uploads/projects/' . $newFileName;
                }
            }
        }
        return null;
    }
}
