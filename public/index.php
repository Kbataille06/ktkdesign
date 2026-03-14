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

// Admin - Portfolio
$router->get('/admin/portfolio', 'AdminPortfolioController#index', 'admin_portfolio');
$router->get('/admin/portfolio/add', 'AdminPortfolioController#add', 'admin_portfolio_add');
$router->post('/admin/portfolio/add', 'AdminPortfolioController#add', 'admin_portfolio_add_post');
$router->get('/admin/portfolio/edit/[i:id]', 'AdminPortfolioController#edit', 'admin_portfolio_edit');
$router->post('/admin/portfolio/edit/[i:id]', 'AdminPortfolioController#edit', 'admin_portfolio_edit_post');
$router->get('/admin/portfolio/delete/[i:id]', 'AdminPortfolioController#delete', 'admin_portfolio_delete');
$router->get('/admin/portfolio/toggle-featured/[i:id]', 'AdminPortfolioController#toggleFeatured', 'admin_portfolio_toggle_featured');
$router->get('/admin/portfolio/toggle-publish/[i:id]', 'AdminPortfolioController#togglePublish', 'admin_portfolio_toggle_publish');
// Admin - Contact / Webmail
$router->get('/admin/contact', 'AdminContactController#index', 'admin_contact');
$router->post('/admin/contact/settings', 'AdminContactController#updateSettings', 'admin_contact_settings_post');
$router->get('/admin/contact/read/[i:id]', 'AdminContactController#markAsRead', 'admin_contact_read');
$router->get('/admin/contact/delete/[i:id]', 'AdminContactController#delete', 'admin_contact_delete');

// Exécution du routeur
$router->run();
