<?php
/**
 * Authentication Controller for MSP Preventivi
 */

class AuthController {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function index() {
        // Show login form
        if (isLoggedIn()) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $this->showLoginForm();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            logActivity('login_get_request', "IP: {$_SERVER['REMOTE_ADDR']}, User-Agent: {$_SERVER['HTTP_USER_AGENT']}");
            $this->index();
            return;
        }

        // Validate CSRF token for login
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            logActivity('csrf_failed', "Action: login, IP: {$_SERVER['REMOTE_ADDR']}, User-Agent: {$_SERVER['HTTP_USER_AGENT']}");
            $error = "Token di sicurezza non valido";
            $this->showLoginForm($error);
            return;
        }

        $username = sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Log login attempt
        logActivity('login_attempt', "Username: {$username}, IP: {$_SERVER['REMOTE_ADDR']}, User-Agent: {$_SERVER['HTTP_USER_AGENT']}");

        // Validate input
        if (empty($username) || empty($password)) {
            logActivity('login_validation_failed', "Username: {$username}, Reason: empty_fields");
            $error = "Inserisci username e password";
            $this->showLoginForm($error);
            return;
        }

        // Check credentials
        $user = dbFetch("SELECT id, username, password, role FROM users WHERE username = ?", [$username]);

        if (!$user || !verifyPassword($password, $user['password'])) {
            logActivity('login_failed', "Username: {$username}, IP: {$_SERVER['REMOTE_ADDR']}, Reason: invalid_credentials");
            $error = "Credenziali non valide";
            $this->showLoginForm($error);
            return;
        }

        // Regenerate session ID to prevent fixation
        session_regenerate_id(true);

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['login_time'] = time();

        logActivity('login_success', "User ID: {$user['id']}, Username: {$username}, Session ID: " . session_id() . ", IP: {$_SERVER['REMOTE_ADDR']}");

        // Redirect to dashboard
        header('Location: index.php?page=dashboard');
        exit;
    }

    public function logout() {
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'unknown';
        logActivity('logout', "User ID: {$user_id}");
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }

    public function changePassword() {
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showChangePasswordForm();
            return;
        }

        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validate input
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = "Tutti i campi sono obbligatori";
            $this->showChangePasswordForm($error);
            return;
        }

        if (strlen($new_password) < PASSWORD_MIN_LENGTH) {
            $error = "La password deve essere di almeno " . PASSWORD_MIN_LENGTH . " caratteri";
            $this->showChangePasswordForm($error);
            return;
        }

        if ($new_password !== $confirm_password) {
            $error = "Le password non coincidono";
            $this->showChangePasswordForm($error);
            return;
        }

        // Verify current password
        $user = dbFetch("SELECT password FROM users WHERE id = ?", [$_SESSION['user_id']]);

        if (!verifyPassword($current_password, $user['password'])) {
            $error = "Password attuale non corretta";
            $this->showChangePasswordForm($error);
            return;
        }

        // Update password
        $hashed_password = hashPassword($new_password);
        dbQuery("UPDATE users SET password = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?", [$hashed_password, $_SESSION['user_id']]);

        logActivity('password_changed', "User ID: {$_SESSION['user_id']}");

        $success = "Password cambiata con successo";
        $this->showChangePasswordForm(null, $success);
    }

    private function showLoginForm($error = null, $success = null) {
        include 'src/views/auth/login.php';
    }

    private function showChangePasswordForm($error = null, $success = null) {
        include 'src/views/auth/change_password.php';
    }
}
?>