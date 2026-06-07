<?php
namespace App\Controllers;

use App\Core\Controller;

class AffiliateController extends Controller {

    public function index() {
        $this->checkModule('toggle_affiliate');
        $this->checkAuth();

        $user_id = $_SESSION['user_id'];

        // Get user referral info
        $stmt = $this->db->prepare("SELECT referral_code FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user_ref_code = $stmt->fetchColumn();

        // Get count of downline members per level
        $stmt = $this->db->prepare("SELECT level, COUNT(*) as count FROM referrals WHERE referrer_id = ? GROUP BY level");
        $stmt->execute([$user_id]);
        $levels_summary = $stmt->fetchAll();

        // Load all downlines with names and dates
        $stmt = $this->db->prepare("SELECT r.*, u.name, u.email, u.created_at as joined_date 
            FROM referrals r 
            JOIN users u ON r.referee_id = u.id 
            WHERE r.referrer_id = ? 
            ORDER BY r.level ASC, r.id DESC");
        $stmt->execute([$user_id]);
        $downline = $stmt->fetchAll();

        $this->render('dashboard/referrals', [
            'referral_code' => $user_ref_code,
            'levels_summary' => $levels_summary,
            'downline' => $downline
        ]);
    }

    public function leaderboard() {
        $this->checkAuth();
        
        $stmt = $this->db->query("SELECT u.name, u.level_achieved, u.profile_photo, 
            (SELECT SUM(points) FROM transactions WHERE user_id = u.id AND type = 'credit' AND status = 'approved') as total_pts 
            FROM users u WHERE u.role = 'user' 
            ORDER BY total_pts DESC LIMIT 10");
        $leaderboard = $stmt->fetchAll();

        $this->render('dashboard/leaderboard', ['leaderboard' => $leaderboard]);
    }
}
