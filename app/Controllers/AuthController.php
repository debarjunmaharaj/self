<?php
namespace App\Controllers;

use App\Core\Controller;

class AuthController extends Controller {
    
    public function showLogin() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        $this->render('auth/login', [], 'layouts/auth_header');
    }

    public function login() {
        $this->validateCsrf();
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->json(['success' => false, 'message' => 'Please enter both email and password.']);
        }

        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] !== 'active') {
                $this->json(['success' => false, 'message' => 'Your account is suspended or banned.']);
            }

            // Standard secure sessions
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];

            $this->json(['success' => true, 'message' => 'Login successful!']);
        } else {
            $this->json(['success' => false, 'message' => 'Invalid email or password.']);
        }
    }

    public function showRegister() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        $this->render('auth/register', [], 'layouts/auth_header');
    }

    public function register() {
        $this->validateCsrf();
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $ref_code = trim($_POST['referral_code'] ?? '');
        $country = trim($_POST['country'] ?? '');

        if (empty($name) || empty($email) || empty($password)) {
            $this->json(['success' => false, 'message' => 'Name, email and password are required.']);
        }

        if ($password !== $confirm_password) {
            $this->json(['success' => false, 'message' => 'Passwords do not match.']);
        }

        // Check if email already registered
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $this->json(['success' => false, 'message' => 'Email is already registered.']);
        }

        // Process referral code if any
        $referred_by = null;
        if (!empty($ref_code)) {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE referral_code = ?");
            $stmt->execute([$ref_code]);
            $referrer = $stmt->fetch();
            if ($referrer) {
                $referred_by = $referrer['id'];
            }
        }

        // Generate unique referral code for the new user
        $new_ref_code = 'REF' . strtoupper(substr(uniqid(), 7, 5));

        $hashedPass = password_hash($password, PASSWORD_BCRYPT);

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("INSERT INTO users (name, email, phone, password, country, referral_code, referred_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $hashedPass, $country, $new_ref_code, $referred_by]);
            $new_user_id = $this->db->lastInsertId();

            // Setup referrals downlines up to 5 levels
            if ($referred_by) {
                // Direct referral (Level 1)
                $stmt = $this->db->prepare("INSERT INTO referrals (referrer_id, referee_id, level) VALUES (?, ?, ?)");
                $stmt->execute([$referred_by, $new_user_id, 1]);

                // Propagate up levels
                $current_upline_id = $referred_by;
                for ($lvl = 2; $lvl <= 5; $lvl++) {
                    $stmt = $this->db->prepare("SELECT referred_by FROM users WHERE id = ?");
                    $stmt->execute([$current_upline_id]);
                    $upline = $stmt->fetch();
                    if ($upline && $upline['referred_by']) {
                        $current_upline_id = $upline['referred_by'];
                        $stmt = $this->db->prepare("INSERT INTO referrals (referrer_id, referee_id, level) VALUES (?, ?, ?)");
                        $stmt->execute([$current_upline_id, $new_user_id, $lvl]);
                    } else {
                        break;
                    }
                }
            }

            $this->db->commit();

            // Auto-login after registration
            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 'user';

            $this->json(['success' => true, 'message' => 'Registration successful!']);
        } catch (\Exception $e) {
            $this->db->rollBack();
            $this->json(['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()]);
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/login');
    }
}
