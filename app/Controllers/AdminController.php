<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\NotificationService;

class AdminController extends Controller {

    public function index() {
        $this->checkAdmin();

        // Admin Statistics
        $total_users = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
        $total_payouts = $this->db->query("SELECT SUM(amount) FROM transactions WHERE type = 'debit' AND status = 'approved' AND reference_type = 'withdrawal'")->fetchColumn() ?? 0.00;
        $pending_tasks = $this->db->query("SELECT COUNT(*) FROM submissions WHERE status = 'pending'")->fetchColumn();
        $pending_withdrawals = $this->db->query("SELECT COUNT(*) FROM transactions WHERE type = 'debit' AND status = 'pending' AND reference_type = 'withdrawal'")->fetchColumn();

        $this->render('admin/dashboard', [
            'total_users' => $total_users,
            'total_payouts' => $total_payouts,
            'pending_tasks' => $pending_tasks,
            'pending_withdrawals' => $pending_withdrawals
        ], 'layouts/admin_header');
    }

    public function settings() {
        $this->checkAdmin();

        $stmt = $this->db->prepare("SELECT content FROM pages WHERE slug = 'home'");
        $stmt->execute();
        $page = $stmt->fetch();
        $home = json_decode($page['content'] ?? '{}', true) ?: [];

        $this->render('admin/settings', ['home' => $home], 'layouts/admin_header');
    }

    public function saveSettings() {
        $this->checkAdmin();
        $this->validateCsrf();

        foreach ($_POST as $key => $value) {
            if ($key === 'csrf_token' || $key === 'home') continue;
            if (is_array($value)) continue;
            
            $stmt = $this->db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $value, $value]);
        }

        $logoUrl = $this->handleSettingUpload('logo_file', ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], 'logo');
        if ($logoUrl) {
            $this->saveSetting('logo_url', $logoUrl);
        }

        $faviconUrl = $this->handleSettingUpload('favicon_file', ['ico', 'jpg', 'jpeg', 'png', 'webp', 'svg'], 'favicon');
        if ($faviconUrl) {
            $this->saveSetting('favicon_url', $faviconUrl);
        }

        if (isset($_POST['home']) && is_array($_POST['home'])) {
            $this->saveHomeContent($_POST['home']);
        }

        $this->redirect('/admin/settings');
    }

    private function saveSetting($key, $value) {
        $stmt = $this->db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->execute([$key, $value, $value]);
    }

    private function handleSettingUpload($field, array $allowedExtensions, $prefix) {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $fileName = $_FILES[$field]['name'] ?? '';
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (!in_array($fileExtension, $allowedExtensions, true)) {
            return null;
        }

        $uploadDir = __DIR__ . '/../../public/uploads/settings/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newFileName = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $fileExtension;
        $destPath = $uploadDir . $newFileName;

        if (!move_uploaded_file($_FILES[$field]['tmp_name'], $destPath)) {
            return null;
        }

        return '/public/uploads/settings/' . $newFileName;
    }

    private function saveHomeContent(array $homeInput) {
        $allowedKeys = [
            'hero_title',
            'hero_desc',
            'hero_cta_text',
            'about_title',
            'about_desc',
            'about_mission',
            'about_vision',
        ];

        $stmt = $this->db->prepare("SELECT content FROM pages WHERE slug = 'home'");
        $stmt->execute();
        $page = $stmt->fetch();
        $home = json_decode($page['content'] ?? '{}', true) ?: [];

        foreach ($allowedKeys as $key) {
            if (array_key_exists($key, $homeInput)) {
                $home[$key] = trim((string)$homeInput[$key]);
            }
        }

        $json = json_encode($home);
        $stmt = $this->db->prepare("INSERT INTO pages (slug, title, content) VALUES ('home', 'Home', ?) ON DUPLICATE KEY UPDATE content = ?");
        $stmt->execute([$json, $json]);
    }

    public function users() {
        $this->checkAdmin();
        $stmt = $this->db->query("SELECT * FROM users ORDER BY id DESC");
        $users = $stmt->fetchAll();

        $this->render('admin/users', ['users' => $users], 'layouts/admin_header');
    }

    public function updateKycStatus() {
        $this->checkAdmin();
        $this->validateCsrf();

        $user_id = $_POST['user_id'] ?? null;
        $status = $_POST['status'] ?? 'unverified';

        if ($user_id) {
            $stmt = $this->db->prepare("UPDATE users SET kyc_status = ? WHERE id = ?");
            $stmt->execute([$status, $user_id]);
        }

        $this->redirect('/admin/users');
    }

    public function updateUserStatus() {
        $this->checkAdmin();
        $this->validateCsrf();

        $user_id = $_POST['user_id'] ?? null;
        $status = $_POST['status'] ?? 'active';

        if ($user_id) {
            $stmt = $this->db->prepare("UPDATE users SET status = ? WHERE id = ?");
            $stmt->execute([$status, $user_id]);
        }

        $this->redirect('/admin/users');
    }

    public function projects() {
        $this->checkAdmin();
        $stmt = $this->db->query("SELECT * FROM projects ORDER BY id DESC");
        $projects = $stmt->fetchAll();

        $this->render('admin/projects', ['projects' => $projects], 'layouts/admin_header');
    }

    public function saveProject() {
        $this->checkAdmin();
        $this->validateCsrf();

        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $instructions = trim($_POST['instructions'] ?? '');
        $reward_points = intval($_POST['reward_points'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        $stmt = $this->db->prepare("INSERT INTO projects (title, category, description, instructions, reward_points, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $category, $description, $instructions, $reward_points, $status]);

        $this->redirect('/admin/projects');
    }

    public function offers() {
        $this->checkAdmin();
        $stmt = $this->db->query("SELECT * FROM offers ORDER BY id DESC");
        $offers = $stmt->fetchAll();

        $this->render('admin/offers', ['offers' => $offers], 'layouts/admin_header');
    }

    public function saveOffer() {
        $this->checkAdmin();
        $this->validateCsrf();

        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $benefits = trim($_POST['benefits'] ?? '');
        $commission = floatval($_POST['commission'] ?? 0.00);
        $instructions = trim($_POST['instructions'] ?? '');
        $status = $_POST['status'] ?? 'active';
        
        $logo_path = '';
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['logo']['tmp_name'];
            $fileName = $_FILES['logo']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'png', 'jpeg'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $uploadDir = __DIR__ . '/../../public/uploads/offers/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $destPath = $uploadDir . $newFileName;
                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $logo_path = '/public/uploads/offers/' . $newFileName;
                }
            }
        }

        $stmt = $this->db->prepare("INSERT INTO offers (title, category, logo, description, benefits, commission, instructions, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $category, $logo_path, $description, $benefits, $commission, $instructions, $status]);

        $this->redirect('/admin/offers');
    }

    public function offerApplications() {
        $this->checkAdmin();
        $stmt = $this->db->query("SELECT oa.*, u.name as user_name, o.title as offer_title, o.commission FROM offer_applications oa 
            JOIN users u ON oa.user_id = u.id 
            JOIN offers o ON oa.offer_id = o.id 
            ORDER BY oa.id DESC");
        $applications = $stmt->fetchAll();

        $this->render('admin/offer_applications', ['applications' => $applications], 'layouts/admin_header');
    }

    public function reviewOfferApplication() {
        $this->checkAdmin();
        $this->validateCsrf();

        $app_id = $_POST['application_id'] ?? null;
        $status = $_POST['status'] ?? 'pending';

        if ($app_id) {
            $this->db->beginTransaction();
            try {
                $stmt = $this->db->prepare("SELECT oa.*, o.commission, o.title as offer_title FROM offer_applications oa JOIN offers o ON oa.offer_id = o.id WHERE oa.id = ?");
                $stmt->execute([$app_id]);
                $app = $stmt->fetch();

                if ($app && $app['status'] === 'pending') {
                    $stmt = $this->db->prepare("UPDATE offer_applications SET status = ? WHERE id = ?");
                    $stmt->execute([$status, $app_id]);

                    if ($status === 'approved') {
                        $amount = floatval($app['commission']);
                        $user_id = $app['user_id'];

                        // Credit commission
                        $stmt = $this->db->prepare("INSERT INTO transactions (user_id, type, amount, reference_type, reference_id, description, status) VALUES (?, 'credit', ?, 'offer', ?, ?, 'approved')");
                        $stmt->execute([$user_id, $amount, $app['offer_id'], "Commission for successful offer application: " . $app['offer_title']]);

                        // Notify user
                        $stmt = $this->db->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'success')");
                        $stmt->execute([$user_id, "Your application for '{$app['offer_title']}' has been approved. Earnings: $" . number_format($amount, 2) . " credited."]);
                    }
                }
                $this->db->commit();
            } catch (\Exception $e) {
                $this->db->rollBack();
                die("Offer review error: " . $e->getMessage());
            }
        }

        $this->redirect('/admin/offer-applications');
    }

    public function submissions() {
        $this->checkAdmin();
        $stmt = $this->db->query("SELECT s.*, u.name as user_name, p.title as project_title, p.reward_points FROM submissions s 
            JOIN users u ON s.user_id = u.id 
            JOIN projects p ON s.project_id = p.id 
            ORDER BY s.id DESC");
        $submissions = $stmt->fetchAll();

        $this->render('admin/submissions', ['submissions' => $submissions], 'layouts/admin_header');
    }

    public function reviewSubmission() {
        $this->checkAdmin();
        $this->validateCsrf();

        $sub_id = $_POST['submission_id'] ?? null;
        $status = $_POST['status'] ?? 'pending';
        $remarks = trim($_POST['admin_remarks'] ?? '');

        if (!$sub_id) {
            die("Invalid Submission ID.");
        }

        try {
            $this->db->beginTransaction();
            $notifService = new NotificationService($this->db, $this->settings);

            // Fetch submission details
            $stmt = $this->db->prepare("SELECT s.*, p.reward_points, p.title as project_title, u.name as user_name FROM submissions s 
                JOIN projects p ON s.project_id = p.id 
                JOIN users u ON s.user_id = u.id
                WHERE s.id = ?");
            $stmt->execute([$sub_id]);
            $sub = $stmt->fetch();

            if ($sub && $sub['status'] === 'pending') {
                // Update submission status
                $stmt = $this->db->prepare("UPDATE submissions SET status = ?, admin_remarks = ? WHERE id = ?");
                $stmt->execute([$status, $remarks, $sub_id]);

                if ($status === 'approved') {
                    $points = $sub['reward_points'];
                    $amount = $points * floatval($this->settings['points_rate'] ?? 0.01);
                    $user_id = $sub['user_id'];

                    // 1. Credit direct reward to the user
                    $stmt = $this->db->prepare("INSERT INTO transactions (user_id, type, amount, points, reference_type, reference_id, description, status) VALUES (?, 'credit', ?, ?, 'project', ?, ?, 'approved')");
                    $stmt->execute([$user_id, $amount, $points, $sub['project_id'], "Reward for completing project: " . $sub['project_title']]);

                    // Send notifications
                    $notifService->send($user_id, "Your task submission for project '{$sub['project_title']}' has been approved. Received {$points} points.", 'success', ['web', 'email']);

                    // 2. Multilevel Affiliate Commission distribution
                    if (($this->settings['toggle_affiliate'] ?? '1') == '1') {
                        // We iterate up the chain for 5 levels
                        $current_ref_id = $user_id;
                        
                        for ($lvl = 1; $lvl <= 5; $lvl++) {
                            // Find who referred the person at the current level
                            $stmt = $this->db->prepare("SELECT referred_by FROM users WHERE id = ?");
                            $stmt->execute([$current_ref_id]);
                            $upline_id = $stmt->fetchColumn();

                            if (!$upline_id) break;

                            $commission_pct = floatval($this->settings["commission_level_{$lvl}"] ?? 0.00);
                            if ($lvl == 1) {
                                $commission_pct = floatval($this->settings['commission_direct'] ?? 50.00);
                            }
                            
                            if ($commission_pct > 0) {
                                $comm_amount = $amount * ($commission_pct / 100);
                                $comm_points = intval($points * ($commission_pct / 100));

                                if ($comm_amount > 0 || $comm_points > 0) {
                                    $stmt = $this->db->prepare("INSERT INTO transactions (user_id, type, amount, points, reference_type, reference_id, description, status) VALUES (?, 'credit', ?, ?, 'referral', ?, ?, 'approved')");
                                    $stmt->execute([$upline_id, $comm_amount, $comm_points, $user_id, "Affiliate Level {$lvl} commission from member '{$sub['user_name']}'"]);

                                    $notifService->send($upline_id, "Received Level {$lvl} referral commission from downline member '{$sub['user_name']}'.", 'info', ['web']);
                                }
                            }

                            // Move up the chain
                            $current_ref_id = $upline_id;
                        }
                    }
                } elseif ($status === 'rejected') {
                    $notifService->send($sub['user_id'], "Your task submission for project '{$sub['project_title']}' has been rejected. Remarks: {$remarks}", 'danger', ['web', 'email']);
                }
            }

            $this->db->commit();
            $this->redirect('/admin/submissions');
        } catch (\Exception $e) {
            $this->db->rollBack();
            die("Submissions review processing error: " . $e->getMessage());
        }
    }

    public function jobs() {
        $this->checkAdmin();
        $stmt = $this->db->query("SELECT * FROM jobs ORDER BY id DESC");
        $jobs = $stmt->fetchAll();

        $this->render('admin/jobs', ['jobs' => $jobs], 'layouts/admin_header');
    }

    public function jobApplications() {
        $this->checkAdmin();
        $stmt = $this->db->query("SELECT ja.*, u.name as user_name, j.title as job_title, j.company_name FROM job_applications ja 
            JOIN users u ON ja.user_id = u.id 
            JOIN jobs j ON ja.job_id = j.id 
            ORDER BY ja.id DESC");
        $applications = $stmt->fetchAll();

        $this->render('admin/job_applications', ['applications' => $applications], 'layouts/admin_header');
    }

    public function reviewJobApplication() {
        $this->checkAdmin();
        $this->validateCsrf();

        $app_id = $_POST['application_id'] ?? null;
        $status = $_POST['status'] ?? 'applied';

        if ($app_id) {
            $stmt = $this->db->prepare("UPDATE job_applications SET status = ? WHERE id = ?");
            $stmt->execute([$status, $app_id]);

            // Notify user
            $stmt = $this->db->prepare("SELECT user_id, job_id FROM job_applications WHERE id = ?");
            $stmt->execute([$app_id]);
            $app = $stmt->fetch();
            if ($app) {
                $stmt = $this->db->prepare("SELECT title FROM jobs WHERE id = ?");
                $stmt->execute([$app['job_id']]);
                $job_title = $stmt->fetchColumn();

                $stmt = $this->db->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'info')");
                $stmt->execute([$app['user_id'], "Your application status for '{$job_title}' has been updated to: " . strtoupper($status)]);
            }
        }

        $this->redirect('/admin/job-applications');
    }

    public function saveJob() {
        $this->checkAdmin();
        $this->validateCsrf();

        $company = trim($_POST['company_name'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $salary = trim($_POST['salary'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $experience = trim($_POST['experience'] ?? '');
        $skills = trim($_POST['skills'] ?? '');

        $stmt = $this->db->prepare("INSERT INTO jobs (company_name, title, salary, location, experience, skills) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$company, $title, $salary, $location, $experience, $skills]);

        $this->redirect('/admin/jobs');
    }

    public function courses() {
        $this->checkAdmin();
        $stmt = $this->db->query("SELECT * FROM courses ORDER BY id DESC");
        $courses = $stmt->fetchAll();

        $this->render('admin/courses', ['courses' => $courses], 'layouts/admin_header');
    }

    public function saveCourse() {
        $this->checkAdmin();
        $this->validateCsrf();

        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = floatval($_POST['price'] ?? 0.00);
        $is_free = $price == 0 ? 1 : 0;

        $stmt = $this->db->prepare("INSERT INTO courses (title, category, description, price, is_free) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $category, $description, $price, $is_free]);

        $this->redirect('/admin/courses');
    }

    public function saveQuiz() {
        $this->checkAdmin();
        $this->validateCsrf();

        $course_id = $_POST['course_id'] ?? null;
        $title = trim($_POST['title'] ?? '');

        if ($course_id) {
            $stmt = $this->db->prepare("INSERT INTO quizzes (course_id, title) VALUES (?, ?)");
            $stmt->execute([$course_id, $title]);
        }

        $this->redirect('/admin/courses');
    }

    public function saveQuizQuestion() {
        $this->checkAdmin();
        $this->validateCsrf();

        $quiz_id = $_POST['quiz_id'] ?? null;
        $question = trim($_POST['question'] ?? '');
        $type = $_POST['type'] ?? 'mcq';
        $correct = trim($_POST['correct_answer'] ?? '');
        $options = $_POST['options'] ?? '';

        if ($quiz_id) {
            $stmt = $this->db->prepare("INSERT INTO quiz_questions (quiz_id, question, type, options, correct_answer) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$quiz_id, $question, $type, $options, $correct]);
        }

        $this->redirect('/admin/courses');
    }

    public function saveLesson() {
        $this->checkAdmin();
        $this->validateCsrf();

        $course_id = $_POST['course_id'] ?? null;
        $title = trim($_POST['title'] ?? '');
        $video = trim($_POST['video_url'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if ($course_id) {
            $stmt = $this->db->prepare("INSERT INTO lessons (course_id, title, video_url, content) VALUES (?, ?, ?, ?)");
            $stmt->execute([$course_id, $title, $video, $content]);
        }

        $this->redirect('/admin/courses');
    }

    public function withdrawals() {
        $this->checkAdmin();
        $stmt = $this->db->query("SELECT t.*, u.name as user_name, u.email as user_email FROM transactions t 
            JOIN users u ON t.user_id = u.id 
            WHERE t.reference_type = 'withdrawal' 
            ORDER BY t.id DESC");
        $withdrawals = $stmt->fetchAll();

        $this->render('admin/withdrawals', ['withdrawals' => $withdrawals], 'layouts/admin_header');
    }

    public function reviewWithdrawal() {
        $this->checkAdmin();
        $this->validateCsrf();

        $tx_id = $_POST['tx_id'] ?? null;
        $status = $_POST['status'] ?? 'pending';

        if ($tx_id) {
            $notifService = new NotificationService($this->db, $this->settings);
            
            $stmt = $this->db->prepare("UPDATE transactions SET status = ? WHERE id = ?");
            $stmt->execute([$status, $tx_id]);

            // Notify user
            $stmt = $this->db->prepare("SELECT user_id, amount FROM transactions WHERE id = ?");
            $stmt->execute([$tx_id]);
            $tx = $stmt->fetch();
            if ($tx) {
                $msg = $status === 'approved' ? "Your withdrawal request of {$tx['amount']} has been approved and processed." : "Your withdrawal request of {$tx['amount']} was rejected.";
                $notifService->send($tx['user_id'], $msg, $status === 'approved' ? 'success' : 'danger', ['web', 'email']);
            }
        }

        $this->redirect('/admin/withdrawals');
    }

    public function pages() {
        $this->checkAdmin();

        $stmt = $this->db->prepare("SELECT content FROM pages WHERE slug = 'home'");
        $stmt->execute();
        $page = $stmt->fetch();
        $home = json_decode($page['content'] ?? '{}', true);

        $this->render('admin/pages', ['home' => $home], 'layouts/admin_header');
    }

    public function savePage() {
        $this->checkAdmin();
        $this->validateCsrf();

        $data = [
            'hero_title' => $_POST['hero_title'] ?? '',
            'hero_desc' => $_POST['hero_desc'] ?? '',
            'hero_cta_text' => $_POST['hero_cta_text'] ?? '',
            'about_title' => $_POST['about_title'] ?? '',
            'about_desc' => $_POST['about_desc'] ?? '',
            'about_mission' => $_POST['about_mission'] ?? '',
            'about_vision' => $_POST['about_vision'] ?? ''
        ];

        $json = json_encode($data);

        $stmt = $this->db->prepare("UPDATE pages SET content = ? WHERE slug = 'home'");
        $stmt->execute([$json]);

        $this->redirect('/admin/pages');
    }
}
