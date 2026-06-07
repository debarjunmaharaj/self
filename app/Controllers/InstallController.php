<?php
namespace App\Controllers;

use App\Core\Controller;
use PDO;
use PDOException;

class InstallController extends Controller {
    
    public function showInstall() {
        // If config already exists, do not run installer
        if (file_exists(__DIR__ . '/../../config/config.php')) {
            $this->redirect('/');
        }
        
        // Render raw installer page without the header layout since the DB isn't connected
        $viewPath = __DIR__ . "/../Views/install.php";
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "Installer view not found.";
        }
    }

    public function processInstall() {
        if (file_exists(__DIR__ . '/../../config/config.php')) {
            $this->json(['success' => false, 'message' => 'System is already installed.']);
        }

        $host = $_POST['db_host'] ?? 'localhost';
        $user = $_POST['db_user'] ?? 'root';
        $pass = $_POST['db_pass'] ?? '';
        $name = $_POST['db_name'] ?? 'earning_hub';
        
        $admin_name = $_POST['admin_name'] ?? 'Admin';
        $admin_email = $_POST['admin_email'] ?? 'admin@netfie.com';
        $admin_pass = $_POST['admin_pass'] ?? 'Admin@123';

        try {
            // First connect to server and create database if not exists
            $dsn = "mysql:host=$host;charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
            
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
            $pdo->exec("USE `$name`;");

            // Execute SQL schema file
            $sqlFile = __DIR__ . '/../../database.sql';
            if (!file_exists($sqlFile)) {
                $this->json(['success' => false, 'message' => 'database.sql file not found.']);
            }
            $sql = file_get_contents($sqlFile);
            $pdo->exec($sql);

            // Insert admin account
            $hashedPass = password_hash($admin_pass, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, referral_code) VALUES (?, ?, ?, 'admin', 'ADMIN100')");
            $stmt->execute([$admin_name, $admin_email, $hashedPass]);

            // Save config file
            $configDir = __DIR__ . '/../../config';
            if (!is_dir($configDir)) {
                mkdir($configDir, 0777, true);
            }

            $configContent = "<?php\nreturn [\n";
            $configContent .= "    'db_host' => " . var_export($host, true) . ",\n";
            $configContent .= "    'db_user' => " . var_export($user, true) . ",\n";
            $configContent .= "    'db_pass' => " . var_export($pass, true) . ",\n";
            $configContent .= "    'db_name' => " . var_export($name, true) . "\n";
            $configContent .= "];\n";

            file_put_contents($configDir . '/config.php', $configContent);

            $this->json(['success' => true, 'message' => 'Platform installed successfully.']);

        } catch (PDOException $e) {
            $this->json(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
        }
    }
}
