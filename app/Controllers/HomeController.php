<?php
namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller {
    public function index() {
        $home = [];

        if ($this->db) {
            $stmt = $this->db->prepare("SELECT content FROM pages WHERE slug = 'home'");
            $stmt->execute();
            $page = $stmt->fetch();
            $home = json_decode($page['content'] ?? '{}', true) ?: [];
        }

        $this->render('home/index', ['home' => $home]);
    }
}
