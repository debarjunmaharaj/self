<?php
// Enable error reporting for debugging during development
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Custom Autoloader for MVC framework
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;

$router = new Router();

// Installer Routes
$router->get('/install', [\App\Controllers\InstallController::class, 'showInstall']);
$router->post('/install', [\App\Controllers\InstallController::class, 'processInstall']);

// Front Routes
$router->get('/', [\App\Controllers\HomeController::class, 'index']);
$router->get('/login', [\App\Controllers\AuthController::class, 'showLogin']);
$router->post('/login', [\App\Controllers\AuthController::class, 'login']);
$router->get('/register', [\App\Controllers\AuthController::class, 'showRegister']);
$router->post('/register', [\App\Controllers\AuthController::class, 'register']);
$router->get('/logout', [\App\Controllers\AuthController::class, 'logout']);

// User Dashboard & Modules Routes
$router->get('/dashboard', [\App\Controllers\DashboardController::class, 'index']);
$router->get('/profile', [\App\Controllers\DashboardController::class, 'profile']);
$router->post('/profile', [\App\Controllers\DashboardController::class, 'updateProfile']);

$router->get('/projects', [\App\Controllers\ProjectController::class, 'index']);
$router->get('/projects/{id}', [\App\Controllers\ProjectController::class, 'show']);
$router->post('/projects/{id}/submit', [\App\Controllers\ProjectController::class, 'submit']);

$router->get('/jobs', [\App\Controllers\JobController::class, 'index']);
$router->get('/jobs/{id}', [\App\Controllers\JobController::class, 'show']);
$router->post('/jobs/{id}/apply', [\App\Controllers\JobController::class, 'apply']);

$router->get('/courses', [\App\Controllers\CourseController::class, 'index']);
$router->get('/courses/{id}', [\App\Controllers\CourseController::class, 'show']);
$router->get('/courses/{id}/lesson/{lesson_id}', [\App\Controllers\CourseController::class, 'lesson']);
$router->post('/courses/{id}/quiz', [\App\Controllers\CourseController::class, 'submitQuiz']);
$router->get('/courses/{id}/certificate', [\App\Controllers\CourseController::class, 'certificate']);

$router->get('/wallet', [\App\Controllers\WalletController::class, 'index']);
$router->post('/wallet/withdraw', [\App\Controllers\WalletController::class, 'withdraw']);
$router->get('/referrals', [\App\Controllers\AffiliateController::class, 'index']);

// Admin Control Panel Routes
$router->get('/admin', [\App\Controllers\AdminController::class, 'index']);
$router->get('/admin/settings', [\App\Controllers\AdminController::class, 'settings']);
$router->post('/admin/settings', [\App\Controllers\AdminController::class, 'saveSettings']);
$router->get('/admin/users', [\App\Controllers\AdminController::class, 'users']);
$router->post('/admin/users/status', [\App\Controllers\AdminController::class, 'updateUserStatus']);
$router->get('/admin/projects', [\App\Controllers\AdminController::class, 'projects']);
$router->post('/admin/projects', [\App\Controllers\AdminController::class, 'saveProject']);
$router->get('/admin/submissions', [\App\Controllers\AdminController::class, 'submissions']);
$router->post('/admin/submissions/action', [\App\Controllers\AdminController::class, 'reviewSubmission']);
$router->get('/admin/jobs', [\App\Controllers\AdminController::class, 'jobs']);
$router->post('/admin/jobs', [\App\Controllers\AdminController::class, 'saveJob']);
$router->get('/admin/courses', [\App\Controllers\AdminController::class, 'courses']);
$router->post('/admin/courses', [\App\Controllers\AdminController::class, 'saveCourse']);
$router->post('/admin/lessons', [\App\Controllers\AdminController::class, 'saveLesson']);
$router->get('/admin/withdrawals', [\App\Controllers\AdminController::class, 'withdrawals']);
$router->post('/admin/withdrawals/action', [\App\Controllers\AdminController::class, 'reviewWithdrawal']);
$router->get('/admin/pages', [\App\Controllers\AdminController::class, 'pages']);
$router->post('/admin/pages', [\App\Controllers\AdminController::class, 'savePage']);

// Dispatch request
$url = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Handle subfolder installation base path removal if needed
$scriptName = $_SERVER['SCRIPT_NAME'];
$basePath = str_replace('/index.php', '', $scriptName);
if ($basePath !== '') {
    $url = substr($url, strlen($basePath));
}

$router->dispatch($url, $method);
