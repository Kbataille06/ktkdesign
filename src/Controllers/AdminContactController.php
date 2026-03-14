<?php
namespace KTK\Controllers;

use KTK\Core\Controller;
use KTK\Core\Auth;
use KTK\Models\Message;
use KTK\Models\About;

class AdminContactController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
    }

    /**
     * Affiche la liste des messages de contact et le formulaire d'email
     */
    public function index(): void
    {
        $messages = Message::getAll();

        // Récupérer l'information "about" pour avoir contact_email
        $aboutModel = new About();
        $about = $aboutModel->getInfo();
        // Fallback s'il n'y a pas d'info du tout
        if (!$about) {
            $about = ['contact_email' => ''];
        }

        $this->render('admin/contact/index.html.twig', [
            'current_page' => 'contact',
            'messages' => $messages,
            'contact_email' => $about['contact_email'] ?? ''
        ]);
    }

    /**
     * Marque un message comme lu et redirige
     */
    public function markAsRead(int $id): void
    {
        Message::markAsRead($id);
        header('Location: /admin/contact');
        exit;
    }

    /**
     * Supprime un message sélectionné
     */
    public function delete(int $id): void
    {
        Message::delete($id);
        header('Location: /admin/contact?deleted=1');
        exit;
    }

    /**
     * Met à jour l'email de réception des messages
     */
    public function updateSettings(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['contact_email'] ?? '');

            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $db = \KTK\Core\Database::getInstance();
                $stmt = $db->prepare("UPDATE about SET contact_email = :email WHERE id = 1");
                $stmt->execute(['email' => $email]);
            }

            header('Location: /admin/contact?saved=1');
            exit;
        }
    }
}
