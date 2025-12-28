<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    // Hiển thị trang đăng ký
    public function showRegister() {
        if (isLoggedIn()) {
            redirect('/');
        }
        require_once __DIR__ . '/../views/auth/register.php';
    }
    
    // Xử lý đăng ký
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/register');
        }
        
        $errors = [];
        
        // Validate
        $fullName = sanitize($_POST['full_name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (empty($fullName)) {
            $errors[] = 'Vui lòng nhập họ tên';
        }
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ';
        } elseif ($this->userModel->emailExists($email)) {
            $errors[] = 'Email đã được sử dụng';
        }
        
        if (empty($phone)) {
            $errors[] = 'Vui lòng nhập số điện thoại';
        }
        
        if (empty($password) || strlen($password) < 6) {
            $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
        }
        
        if ($password !== $confirmPassword) {
            $errors[] = 'Mật khẩu xác nhận không khớp';
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            redirect('/register');
        }
        
        // Đăng ký
        $data = [
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'password' => $password
        ];
        
        if ($this->userModel->register($data)) {
            $_SESSION['success'] = 'Đăng ký thành công! Vui lòng đăng nhập.';
            redirect('/login');
        } else {
            $_SESSION['errors'] = ['Đăng ký thất bại. Vui lòng thử lại.'];
            redirect('/register');
        }
    }
    
    // Hiển thị trang đăng nhập
    public function showLogin() {
        if (isLoggedIn()) {
            redirect('/');
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }
    
    // Xử lý đăng nhập
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/login');
        }
        
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $_SESSION['errors'] = ['Vui lòng nhập đầy đủ thông tin'];
            redirect('/login');
        }
        
        $user = $this->userModel->login($email, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            $_SESSION['success'] = 'Đăng nhập thành công!';
            
            // Redirect về trang trước đó hoặc trang chủ
            $redirect = $_SESSION['redirect_after_login'] ?? '/';
            unset($_SESSION['redirect_after_login']);
            redirect($redirect);
        } else {
            $_SESSION['errors'] = ['Email hoặc mật khẩu không đúng'];
            redirect('/login');
        }
    }
    
    // Đăng xuất
    public function logout() {
        session_destroy();
        redirect('/');
    }
    
    // Hiển thị trang profile
    public function showProfile() {
        if (!isLoggedIn()) {
            $_SESSION['redirect_after_login'] = '/profile';
            redirect('/login');
        }
        
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        require_once __DIR__ . '/../views/user/profile.php';
    }
    
    // Cập nhật profile
    public function updateProfile() {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/');
        }
        
        $data = [
            'full_name' => sanitize($_POST['full_name'] ?? ''),
            'phone' => sanitize($_POST['phone'] ?? ''),
            'address' => sanitize($_POST['address'] ?? ''),
            'district' => sanitize($_POST['district'] ?? ''),
            'city' => sanitize($_POST['city'] ?? '')
        ];
        
        if ($this->userModel->updateProfile($_SESSION['user_id'], $data)) {
            $_SESSION['user_name'] = $data['full_name'];
            $_SESSION['success'] = 'Cập nhật thông tin thành công!';
        } else {
            $_SESSION['errors'] = ['Cập nhật thất bại'];
        }
        
        redirect('/profile');
    }
    
    // Đổi mật khẩu
    public function changePassword() {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/');
        }
        
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        $errors = [];
        
        // Validate
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        if (!password_verify($currentPassword, $user['password'])) {
            $errors[] = 'Mật khẩu hiện tại không đúng';
        }
        
        if (strlen($newPassword) < 6) {
            $errors[] = 'Mật khẩu mới phải có ít nhất 6 ký tự';
        }
        
        if ($newPassword !== $confirmPassword) {
            $errors[] = 'Mật khẩu xác nhận không khớp';
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            redirect('/profile');
        }
        
        if ($this->userModel->changePassword($_SESSION['user_id'], $newPassword)) {
            $_SESSION['success'] = 'Đổi mật khẩu thành công!';
        } else {
            $_SESSION['errors'] = ['Đổi mật khẩu thất bại'];
        }
        
        redirect('/profile');
    }
    
    // Upload avatar
    public function updateAvatar() {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/');
        }
        
        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['errors'] = ['Vui lòng chọn ảnh'];
            redirect('/profile');
        }
        
        $file = $_FILES['avatar'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        
        // Validate file type
        if (!in_array($file['type'], $allowedTypes)) {
            $_SESSION['errors'] = ['Chỉ chấp nhận file ảnh (JPG, PNG, GIF)'];
            redirect('/profile');
        }
        
        // Validate file size
        if ($file['size'] > $maxSize) {
            $_SESSION['errors'] = ['Kích thước ảnh không được vượt quá 2MB'];
            redirect('/profile');
        }
        
        // Create avatars directory if not exists
        $uploadDir = __DIR__ . '/../public/uploads/avatars/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $extension;
        $uploadPath = $uploadDir . $filename;
        
        // Delete old avatar if exists
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        if (!empty($user['avatar']) && file_exists($uploadDir . $user['avatar'])) {
            unlink($uploadDir . $user['avatar']);
        }
        
        // Upload file
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            if ($this->userModel->updateAvatar($_SESSION['user_id'], $filename)) {
                $_SESSION['success'] = 'Cập nhật avatar thành công!';
            } else {
                $_SESSION['errors'] = ['Cập nhật avatar thất bại'];
            }
        } else {
            $_SESSION['errors'] = ['Upload ảnh thất bại'];
        }
        
        redirect('/profile');
    }
}
