<?php
namespace App\Controllers;

use App\Core\Controller;

class JobController extends Controller {

    public function index() {
        $this->checkModule('toggle_jobs');
        $this->checkAuth();

        $stmt = $this->db->query("SELECT * FROM jobs WHERE status = 'active' ORDER BY id DESC");
        $jobs = $stmt->fetchAll();

        $this->render('jobs/index', ['jobs' => $jobs]);
    }

    public function show($id) {
        $this->checkModule('toggle_jobs');
        $this->checkAuth();

        $stmt = $this->db->prepare("SELECT * FROM jobs WHERE id = ?");
        $stmt->execute([$id]);
        $job = $stmt->fetch();

        if (!$job) {
            die("Job not found.");
        }

        // Check user application status
        $stmt = $this->db->prepare("SELECT * FROM job_applications WHERE user_id = ? AND job_id = ?");
        $stmt->execute([$_SESSION['user_id'], $id]);
        $application = $stmt->fetch();

        $this->render('jobs/show', [
            'job' => $job,
            'application' => $application
        ]);
    }

    public function apply($id) {
        $this->checkModule('toggle_jobs');
        $this->checkAuth();
        $this->validateCsrf();

        $cover_letter = trim($_POST['cover_letter'] ?? '');
        $resume_path = '';

        if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['resume']['tmp_name'];
            $fileName = $_FILES['resume']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['pdf', 'doc', 'docx'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $uploadDir = __DIR__ . '/../../public/uploads/resumes/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $destPath = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $resume_path = '/public/uploads/resumes/' . $newFileName;
                }
            }
        }

        if (empty($resume_path)) {
            die("Please upload a valid PDF or DOC resume.");
        }

        $stmt = $this->db->prepare("INSERT INTO job_applications (user_id, job_id, resume, cover_letter, status) VALUES (?, ?, ?, ?, 'applied')");
        if ($stmt->execute([$_SESSION['user_id'], $id, $resume_path, $cover_letter])) {
            $this->redirect("/jobs/{$id}");
        } else {
            die("Job application submission failed.");
        }
    }
}
