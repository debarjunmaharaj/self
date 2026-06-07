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

    public function googleRedirect() {
        if (($this->settings['toggle_google_login'] ?? '0') !== '1') {
            die('Google login is disabled.');
        }

        $clientId = trim($this->settings['google_client_id'] ?? '');
        $clientSecret = trim($this->settings['google_client_secret'] ?? '');
        if ($clientId === '' || $clientSecret === '') {
            die('Google login is not configured.');
        }

        $state = bin2hex(random_bytes(16));
        $_SESSION['google_oauth_state'] = $state;

        $params = [
            'client_id' => $clientId,
            'redirect_uri' => $this->getGoogleCallbackUrl(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ];

        header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params));
        exit;
    }

    public function googleCallback() {
        if (($this->settings['toggle_google_login'] ?? '0') !== '1') {
            die('Google login is disabled.');
        }

        $state = $_GET['state'] ?? '';
        if (!$state || !isset($_SESSION['google_oauth_state']) || !hash_equals($_SESSION['google_oauth_state'], $state)) {
            die('Invalid Google login state.');
        }
        unset($_SESSION['google_oauth_state']);

        $code = $_GET['code'] ?? '';
        if ($code === '') {
            die('Google authorization code missing.');
        }

        $token = $this->requestGoogleToken($code);
        $profile = $this->getGoogleProfile($token);
        if (empty($profile['email'])) {
            die('Google did not return an email address.');
        }

        $user = $this->findOrCreateGoogleUser($profile);
        if ($user['status'] !== 'active') {
            die('Your account is suspended or banned.');
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        $this->redirect('/dashboard');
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

    private function getGoogleCallbackUrl() {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $scheme . '://' . $host . $this->getBasePath() . '/auth/google/callback';
    }

    private function requestGoogleToken($code) {
        $payload = http_build_query([
            'code' => $code,
            'client_id' => trim($this->settings['google_client_id'] ?? ''),
            'client_secret' => trim($this->settings['google_client_secret'] ?? ''),
            'redirect_uri' => $this->getGoogleCallbackUrl(),
            'grant_type' => 'authorization_code',
        ]);

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $payload,
                'ignore_errors' => true,
            ],
        ]);

        $response = file_get_contents('https://oauth2.googleapis.com/token', false, $context);
        $token = json_decode($response ?: '{}', true);
        if (empty($token['access_token']) && empty($token['id_token'])) {
            die('Google token request failed.');
        }

        return $token;
    }

    private function getGoogleProfile(array $token) {
        if (!empty($token['id_token'])) {
            $parts = explode('.', $token['id_token']);
            if (count($parts) >= 2) {
                $payload = json_decode($this->base64UrlDecode($parts[1]), true);
                if (!empty($payload['email'])) {
                    return [
                        'email' => $payload['email'],
                        'name' => $payload['name'] ?? $payload['email'],
                        'picture' => $payload['picture'] ?? null,
                    ];
                }
            }
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "Authorization: Bearer " . ($token['access_token'] ?? '') . "\r\n",
                'ignore_errors' => true,
            ],
        ]);
        $response = file_get_contents('https://www.googleapis.com/oauth2/v3/userinfo', false, $context);
        return json_decode($response ?: '{}', true) ?: [];
    }

    private function base64UrlDecode($value) {
        $remainder = strlen($value) % 4;
        if ($remainder) {
            $value .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($value, '-_', '+/'));
    }

    private function findOrCreateGoogleUser(array $profile) {
        $email = trim($profile['email']);
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user) {
            if (!empty($profile['picture']) && empty($user['profile_photo'])) {
                $stmt = $this->db->prepare("UPDATE users SET profile_photo = ? WHERE id = ?");
                $stmt->execute([$profile['picture'], $user['id']]);
                $user['profile_photo'] = $profile['picture'];
            }
            return $user;
        }

        $name = trim($profile['name'] ?? '') ?: $email;
        $refCode = 'REF' . strtoupper(substr(uniqid(), 7, 5));
        $password = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);

        $stmt = $this->db->prepare("INSERT INTO users (name, email, password, profile_photo, referral_code) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $password, $profile['picture'] ?? null, $refCode]);

        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$this->db->lastInsertId()]);
        return $stmt->fetch();
    }
}
