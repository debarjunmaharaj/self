<?php
namespace App\Controllers;

use App\Core\Controller;

class OfferController extends Controller {

    public function index() {
        $this->checkAuth();
        
        $stmt = $this->db->query("SELECT * FROM offers WHERE status = 'active' ORDER BY id DESC");
        $offers = $stmt->fetchAll();

        $this->render('offers/index', ['offers' => $offers]);
    }

    public function show($id) {
        $this->checkAuth();

        $stmt = $this->db->prepare("SELECT * FROM offers WHERE id = ?");
        $stmt->execute([$id]);
        $offer = $stmt->fetch();

        if (!$offer) {
            die("Offer not found.");
        }

        // Check if user already applied
        $stmt = $this->db->prepare("SELECT * FROM offer_applications WHERE user_id = ? AND offer_id = ?");
        $stmt->execute([$_SESSION['user_id'], $id]);
        $application = $stmt->fetch();

        $this->render('offers/show', [
            'offer' => $offer,
            'application' => $application
        ]);
    }

    public function apply($id) {
        $this->checkAuth();
        $this->validateCsrf();

        $notes = trim($_POST['notes'] ?? '');

        // Prevent duplicate applications
        $stmt = $this->db->prepare("SELECT id FROM offer_applications WHERE user_id = ? AND offer_id = ?");
        $stmt->execute([$_SESSION['user_id'], $id]);
        if ($stmt->fetch()) {
            $this->redirect("/offers/{$id}");
        }

        $stmt = $this->db->prepare("INSERT INTO offer_applications (user_id, offer_id, notes) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $id, $notes]);

        $this->redirect("/offers/{$id}");
    }
}
