<?php
namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller {
    public function index() {
        // Load CMS homepage settings from the database
        $stmt = $this->db->prepare("SELECT content FROM pages WHERE slug = 'home'");
        $stmt->execute();
        $page = $stmt->fetch();
        $homepageData = json_decode($page['content'] ?? '{}', true);

        // Fetch recent projects
        $stmt = $this->db->query("SELECT * FROM projects WHERE status = 'active' ORDER BY id DESC LIMIT 6");
        $projects = $stmt->fetchAll();

        // Fetch recent jobs
        $stmt = $this->db->query("SELECT * FROM jobs WHERE status = 'active' ORDER BY id DESC LIMIT 4");
        $jobs = $stmt->fetchAll();

        // Fetch recent courses
        $stmt = $this->db->query("SELECT * FROM courses WHERE status = 'active' ORDER BY id DESC LIMIT 4");
        $courses = $stmt->fetchAll();

        $this->render('home', [
            'homepage' => $homepageData,
            'projects' => $projects,
            'jobs' => $jobs,
            'courses' => $courses
        ]);
    }
}
