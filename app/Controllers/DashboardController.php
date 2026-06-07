<?php
namespace App\Controllers;

use App\Core\Controller;

class DashboardController extends Controller {

    public function index() {
        $this->checkAuth();
        $user_id = $_SESSION['user_id'];

        // Get user details
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        // Calculate user point stats
        $stmt = $this->db->prepare("SELECT 
            SUM(CASE WHEN status = 'approved' THEN points ELSE 0 END) as approved_pts,
            SUM(CASE WHEN status = 'pending' THEN points ELSE 0 END) as pending_pts,
            SUM(CASE WHEN status = 'rejected' THEN points ELSE 0 END) as rejected_pts
            FROM transactions WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $points = $stmt->fetch();

        // Count referrals
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM referrals WHERE referrer_id = ?");
        $stmt->execute([$user_id]);
        $referrals_count = $stmt->fetchColumn();

        // Fetch recent transactions
        $stmt = $this->db->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY id DESC LIMIT 5");
        $stmt->execute([$user_id]);
        $transactions = $stmt->fetchAll();

        // Fetch user notifications
        $stmt = $this->db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT 5");
        $stmt->execute([$user_id]);
        $notifications = $stmt->fetchAll();

        // Wallet Balance (calculated from credits/debits)
        $stmt = $this->db->prepare("SELECT 
            SUM(CASE WHEN type = 'credit' AND status = 'approved' THEN amount ELSE 0 END) - 
            SUM(CASE WHEN type = 'debit' AND status IN ('approved', 'pending') THEN amount ELSE 0 END) as balance 
            FROM transactions WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $wallet_balance = $stmt->fetchColumn() ?? 0.00;

        // Earning history for line chart (last 7 days)
        $stmt = $this->db->prepare("SELECT DATE(created_at) as date, SUM(amount) as total 
            FROM transactions 
            WHERE user_id = ? AND type = 'credit' AND status = 'approved' 
            GROUP BY DATE(created_at) 
            ORDER BY DATE(created_at) ASC LIMIT 7");
        $stmt->execute([$user_id]);
        $chart_data = $stmt->fetchAll();

        $chart_labels = [];
        $chart_values = [];
        foreach ($chart_data as $data) {
            $chart_labels[] = $data['date'];
            $chart_values[] = floatval($data['total']);
        }

        $this->render('dashboard/index', [
            'user' => $user,
            'approved_pts' => $points['approved_pts'] ?? 0,
            'pending_pts' => $points['pending_pts'] ?? 0,
            'rejected_pts' => $points['rejected_pts'] ?? 0,
            'total_pts' => ($points['approved_pts'] ?? 0) + ($points['pending_pts'] ?? 0) + ($points['rejected_pts'] ?? 0),
            'referrals_count' => $referrals_count,
            'wallet_balance' => max(0, $wallet_balance),
            'transactions' => $transactions,
            'notifications' => $notifications,
            'chart_labels' => json_encode($chart_labels),
            'chart_values' => json_encode($chart_values)
        ]);
    }

    public function profile() {
        $this->checkAuth();
        $user_id = $_SESSION['user_id'];
        
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        $this->render('dashboard/profile', ['user' => $user]);
    }

    public function updateProfile() {
        $this->checkAuth();
        $user_id = $_SESSION['user_id'];
        
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $country = trim($_POST['country'] ?? '');
        
        // Handle profile photo upload
        $photo_path = $_POST['current_photo'] ?? '';
        if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['profile_photo']['tmp_name'];
            $fileName = $_FILES['profile_photo']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            $allowedExtensions = ['jpg', 'png', 'jpeg'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $uploadDir = __DIR__ . '/../../public/uploads/profiles/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $destPath = $uploadDir . $newFileName;
                
                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $photo_path = '/public/uploads/profiles/' . $newFileName;
                }
            }
        }

        $stmt = $this->db->prepare("UPDATE users SET name = ?, phone = ?, country = ?, profile_photo = ? WHERE id = ?");
        if ($stmt->execute([$name, $phone, $country, $photo_path, $user_id])) {
            $_SESSION['user_name'] = $name;
            $this->redirect('/profile');
        } else {
            die("Profile update failed.");
        }
    }
}
