<?php
/**
 * CMS KTK Designed - Front Controller
 */

// Autoload de Composer
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use KTK\Core\Router;

// Chargement des variables d'environnement
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Initialisation de la session
session_name($_ENV['SESSION_NAME'] ?? 'ktk_session');
session_start();

// Initialisation du Routeur
$router = new Router();

// Routes Frontend
$router->get('/', 'FrontController#home', 'home');
$router->get('/studio', 'FrontController#studio', 'studio');
$router->get('/studio/[*:slug]', 'FrontController#studioDetail', 'studio_detail');
$router->get('/blog', 'FrontController#blog', 'blog');
$router->get('/blog/[*:slug]', 'FrontController#blogDetail', 'blog_detail');
$router->get('/expertises', 'FrontController#expertises', 'expertises');
$router->get('/a-propos', 'FrontController#about', 'about');
$router->get('/contact', 'FrontController#contact', 'contact');
$router->post('/contact', 'FrontController#contact', 'contact_post');

// Routes Admin (Back-office)
$router->get('/admin/login', 'AdminController#login', 'admin_login');
$router->post('/admin/login', 'AdminController#login', 'admin_login_post');
$router->get('/admin/logout', 'AdminController#logout', 'admin_logout');
$router->get('/admin', 'AdminController#dashboard', 'admin_dashboard');

// Exécution du routeur
$router->run();
