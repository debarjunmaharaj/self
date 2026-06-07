<?php
namespace App\Controllers;

use App\Core\Controller;

class ProjectController extends Controller {

    public function index() {
        $this->checkModule('toggle_projects');
        $this->checkAuth();

        $stmt = $this->db->query("SELECT * FROM projects WHERE status = 'active' ORDER BY id DESC");
        $projects = $stmt->fetchAll();

        $this->render('projects/index', ['projects' => $projects]);
    }

    public function show($id) {
        $this->checkModule('toggle_projects');
        $this->checkAuth();

        $stmt = $this->db->prepare("SELECT * FROM projects WHERE id = ?");
        $stmt->execute([$id]);
        $project = $stmt->fetch();

        if (!$project) {
            die("Project not found.");
        }

        // Check if user has already submitted proof for this project
        $stmt = $this->db->prepare("SELECT * FROM submissions WHERE user_id = ? AND project_id = ?");
        $stmt->execute([$_SESSION['user_id'], $id]);
        $submission = $stmt->fetch();

        $this->render('projects/show', [
            'project' => $project,
            'submission' => $submission
        ]);
    }

    public function submit($id) {
        $this->checkModule('toggle_projects');
        $this->checkAuth();
        $this->validateCsrf();

        $notes = trim($_POST['notes'] ?? '');
        $screenshot_path = '';

        if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['screenshot']['tmp_name'];
            $fileName = $_FILES['screenshot']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['jpg', 'png', 'jpeg', 'pdf'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $uploadDir = __DIR__ . '/../../public/uploads/submissions/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $destPath = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $screenshot_path = '/public/uploads/submissions/' . $newFileName;
                }
            }
        }

        $stmt = $this->db->prepare("INSERT INTO submissions (user_id, project_id, screenshot, notes, status) VALUES (?, ?, ?, ?, 'pending')");
        if ($stmt->execute([$_SESSION['user_id'], $id, $screenshot_path, $notes])) {
            $this->redirect("/projects/{$id}");
        } else {
            die("Task submission failed.");
        }
    }
}
