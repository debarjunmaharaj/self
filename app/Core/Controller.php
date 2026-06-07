<?php
namespace App\Core;

class Controller {
    protected $db;
    protected $settings = [];

    public function __construct() {
        if (file_exists(__DIR__ . '/../../config/config.php')) {
            $this->db = Database::getInstance()->getConnection();
            $this->loadSettings();
        }
    }

    private function loadSettings() {
        if ($this->db) {
            $stmt = $this->db->query("SELECT setting_key, setting_value FROM settings");
            while ($row = $stmt->fetch()) {
                $this->settings[$row['setting_key']] = $row['setting_value'];
            }
        }
    }

    protected function getBasePath() {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        return str_replace('/index.php', '', $scriptName);
    }

    protected function getSetting($key, $default = null) {
        return $this->settings[$key] ?? $default;
    }

    protected function render($view, $data = [], $layout = 'layouts/header') {
        extract($data);
        $settings = $this->settings;
        $basePath = $this->getBasePath();
        
        // CSRF protection token
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        $csrf_token = $_SESSION['csrf_token'];

        ob_start();
        $viewPath = __DIR__ . "/../Views/{$view}.php";
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "View {$view} not found.";
        }
        $content = ob_get_clean();

        $layoutPath = __DIR__ . "/../Views/{$layout}.php";
        if (strpos($layout, 'admin') !== false) {
            $footer = 'layouts/admin_footer.php';
        } elseif (strpos($layout, 'auth') !== false) {
            $footer = 'layouts/auth_footer.php';
        } else {
            $footer = 'layouts/footer.php';
        }
        $footerPath = __DIR__ . "/../Views/" . $footer;

        if (file_exists($layoutPath)) {
            require $layoutPath;
            echo $content;
            if (file_exists($footerPath)) {
                require $footerPath;
            }
        } else {
            echo $content;
        }
    }

    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect($url) {
        $basePath = $this->getBasePath();
        // Only prepend basePath if URL doesn't already include it and is a relative path
        if (strpos($url, 'http') !== 0 && strpos($url, $basePath) !== 0) {
            $url = $basePath . $url;
        }
        header("Location: {$url}");
        exit;
    }

    protected function checkModule($moduleKey) {
        if (isset($this->settings[$moduleKey]) && $this->settings[$moduleKey] == '0') {
            $this->redirect('/dashboard');
        }
    }

    protected function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }

    protected function checkAdmin() {
        $this->checkAuth();
        if ($_SESSION['user_role'] !== 'admin') {
            $this->redirect('/dashboard');
        }
    }
    
    protected function validateCsrf() {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            http_response_code(403);
            die("CSRF verification failed.");
        }
    }
}
