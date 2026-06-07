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

        // Gamification: Calculate Level and Progress
        $approved_pts = intval($points['approved_pts'] ?? 0);
        $level = 'Bronze';
        $next_level = 'Silver';
        $next_level_pts = 1000;
        
        if ($approved_pts >= 10000) {
            $level = 'Diamond';
            $next_level = 'MAX';
            $next_level_pts = 10000;
        } elseif ($approved_pts >= 5000) {
            $level = 'Platinum';
            $next_level = 'Diamond';
            $next_level_pts = 10000;
        } elseif ($approved_pts >= 2500) {
            $level = 'Gold';
            $next_level = 'Platinum';
            $next_level_pts = 5000;
        } elseif ($approved_pts >= 1000) {
            $level = 'Silver';
            $next_level = 'Gold';
            $next_level_pts = 2500;
        }

        if ($level !== $user['level_achieved']) {
            $stmt = $this->db->prepare("UPDATE users SET level_achieved = ? WHERE id = ?");
            $stmt->execute([$level, $user_id]);
        }

        $level_progress = min(100, round(($approved_pts / $next_level_pts) * 100));

        // Check if checked in today
        $stmt = $this->db->prepare("SELECT id FROM daily_checkins WHERE user_id = ? AND checkin_date = CURRENT_DATE");
        $stmt->execute([$user_id]);
        $checked_in_today = (bool)$stmt->fetch();

        $this->render('dashboard/index', [
            'checked_in_today' => $checked_in_today,
            'level' => $level,
            'next_level' => $next_level,
            'next_level_pts' => $next_level_pts,
            'level_progress' => $level_progress,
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

    public function dailyCheckin() {
        $this->checkAuth();
        $this->validateCsrf();
        $user_id = $_SESSION['user_id'];

        $today = date('Y-m-d');

        try {
            $this->db->beginTransaction();

            // Check if already checked in
            $stmt = $this->db->prepare("SELECT id FROM daily_checkins WHERE user_id = ? AND checkin_date = ?");
            $stmt->execute([$user_id, $today]);
            if ($stmt->fetch()) {
                $this->db->rollBack();
                $this->json(['success' => false, 'message' => 'Already checked in today!']);
            }

            // Record checkin
            $stmt = $this->db->prepare("INSERT INTO daily_checkins (user_id, checkin_date) VALUES (?, ?)");
            $stmt->execute([$user_id, $today]);

            // Reward points (e.g., 10 points)
            $points = 10;
            $amount = $points * floatval($this->settings['points_rate'] ?? 0.01);

            $stmt = $this->db->prepare("INSERT INTO transactions (user_id, type, amount, points, reference_type, description, status) VALUES (?, 'credit', ?, ?, 'bonus', 'Daily Check-in Reward', 'approved')");
            $stmt->execute([$user_id, $amount, $points]);

            $this->db->commit();
            $this->json(['success' => true, 'message' => "Successfully checked in! Received {$points} points."]);
        } catch (\Exception $e) {
            $this->db->rollBack();
            $this->json(['success' => false, 'message' => 'Check-in failed.']);
        }
    }

    public function kyc() {
        $this->checkAuth();
        $user_id = $_SESSION['user_id'];
        $stmt = $this->db->prepare("SELECT kyc_status, kyc_document FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        $this->render('dashboard/kyc', ['user' => $user]);
    }

    public function submitKyc() {
        $this->checkAuth();
        $this->validateCsrf();
        $user_id = $_SESSION['user_id'];

        if (isset($_FILES['kyc_document']) && $_FILES['kyc_document']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['kyc_document']['tmp_name'];
            $fileName = $_FILES['kyc_document']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            $allowedExtensions = ['jpg', 'png', 'jpeg', 'pdf'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $uploadDir = __DIR__ . '/../../public/uploads/kyc/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $destPath = $uploadDir . $newFileName;
                
                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $doc_path = '/public/uploads/kyc/' . $newFileName;
                    $stmt = $this->db->prepare("UPDATE users SET kyc_status = 'pending', kyc_document = ? WHERE id = ?");
                    $stmt->execute([$doc_path, $user_id]);
                    $this->redirect('/kyc');
                }
            }
        }
        die("KYC upload failed.");
    }

    public function updateProfile() {
        $this->checkAuth();
        $this->validateCsrf();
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
