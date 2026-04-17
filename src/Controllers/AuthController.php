<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/EmailController.php';

class AuthController {
    private $db;
    private $emailController;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->db = $GLOBALS['db'];
        $this->emailController = new EmailController();
    }

    public function login($username, $password, $role) {
        $errors = array();

        if (empty($username)) $errors['username'] = "Username required";
        if (empty($password)) $errors['password'] = "Password required";

        if (count($errors) === 0) {
            $sql = "SELECT * FROM users WHERE (email=? OR username=?) AND role=? LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('ssi', $username, $username, $role);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                $this->setUserSession($user);
                return array('success' => true, 'redirect' => $this->getRedirectPath($role));
            } else {
                $errors['login_fail'] = "Wrong credentials";
            }
        }
        return array('success' => false, 'errors' => $errors);
    }

    public function signup($data, $role = 1) {
        $errors = array();
        
        // Basic Validation
        if (empty($data['username'])) $errors['username'] = "Username required";
        if (empty($data['email'])) $errors['email'] = "Email required";
        if (empty($data['password'])) $errors['password'] = "Password required";
        if ($data['password'] !== $data['passwordConf']) $errors['password'] = "Passwords do not match";

        // Check if exists
        if (count($errors) === 0) {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email=? OR username=? LIMIT 1");
            $stmt->bind_param('ss', $data['email'], $data['username']);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $errors['exists'] = "User already exists";
            }
        }

        if (count($errors) === 0) {
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            $token = bin2hex(random_bytes(50));
            $verified = 0;

            $sql = "INSERT INTO users (username, email, contact, address, gender, verified, token, password, role) VALUES (?,?,?,?,?,?,?,?,?)";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('sssssissi', $data['username'], $data['email'], $data['contact'], $data['address'], $data['gender'], $verified, $token, $password, $role);
            
            if ($stmt->execute()) {
                $user_id = $this->db->insert_id;
                
                // Remove auto-login. User must verify email first.
                // $this->setUserSession($user);
                
                if ($this->emailController->sendVerificationEmail($data['email'], $token, 'index.php')) {
                    return array('success' => true, 'redirect' => 'pending_verification.php');
                } else {
                    $errors['email'] = "Đăng ký thành công nhưng không thể gửi email xác thực. Vui lòng liên hệ hỗ trợ.";
                }
            } else {
                $errors['db'] = "Database error";
            }
        }
        return array('success' => false, 'errors' => $errors);
    }

    public function logout($role) {
        session_destroy();
        unset($_SESSION['id']);
        header('location: ' . $this->getLoginPath($role));
        exit();
    }

    public function verify($token, $role) {
        $sql = "SELECT * FROM users WHERE token=? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user) {
            $stmt = $this->db->prepare("UPDATE users SET verified=1 WHERE token=?");
            $stmt->bind_param('s', $token);
            if ($stmt->execute()) {
                $this->setUserSession($user);
                $_SESSION['verified'] = 1;
                $_SESSION['message'] = "Tài khoản của bạn đã được xác thực thành công!";
                header('location: index.php');
                exit();
            }
        }
        return false;
    }

    /**
     * @param string $email
     * @return array
     */
    public function forgotPassword($email) {
        $errors = array();
        if (empty($email)) {
            $errors['email'] = "Email required";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Email address is invalid";
        }

        if (count($errors) === 0) {
            $sql = "SELECT * FROM users WHERE email=? LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();

            if ($user) {
                $token = $user['token'];
                if ($this->emailController->sendPasswordResetLink($email, $token, 'index.php')) {
                    return array('success' => true, 'redirect' => 'password_message.php');
                } else {
                    $errors['email'] = "Could not send recovery email. Please try again later.";
                }
            } else {
                $errors['email'] = "User not found with this email";
            }
        }
        return array('success' => false, 'errors' => $errors);
    }

    public function updatePassword($password, $passwordConf, $email) {
        $errors = array();
        if (empty($password)) $errors['password'] = "Password required";
        if ($password !== $passwordConf) $errors['password'] = "Passwords do not match";

        if (count($errors) === 0) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password=? WHERE email=?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('ss', $hashedPassword, $email);
            if ($stmt->execute()) {
                $role = $_SESSION['role'] ?? 1;
                return array('success' => true, 'redirect' => $this->getLoginPath($role));
            } else {
                $errors['db'] = "Database error: failed to update password";
            }
        }
        return array('success' => false, 'errors' => $errors);
    }

    private function setUserSession($user) {
        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['verified'] = $user['verified'];
        $_SESSION['role'] = $user['role'] ?? 1;
    }

    private function getRedirectPath($role) {
        switch($role) {
            case 3: return 'admin_dashboard.php';
            case 2: return 'staff_view.php';
            default: return 'menu_milktea.php';
        }
    }

    private function getLoginPath($role) {
        switch($role) {
            case 3: return 'adminlogin.php';
            case 2: return 'stafflogin.php';
            default: return 'login.php';
        }
    }
}
?>
