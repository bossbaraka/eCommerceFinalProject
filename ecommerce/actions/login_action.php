<?php


session_start();
require_once __DIR__ . '/../config/database.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/customer/login.php');
    exit;
}

$email    = trim($_POST['email']    ?? '');
$password = trim($_POST['password'] ?? '');


if (empty($email) || empty($password)) {
    $_SESSION['error'] = 'يرجى إدخال البريد الإلكتروني وكلمة المرور';
    header('Location: ' . BASE_URL . '/customer/login.php');
    exit;
}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'البريد الإلكتروني غير صحيح';
    header('Location: ' . BASE_URL . '/customer/login.php');
    exit;
}

try {
    $pdo = getDBConnection();
    
    
    $stmt = $pdo->prepare(
        "SELECT user_id, full_name, email, password, role 
         FROM users 
         WHERE email = ? 
         LIMIT 1"
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    
    if ($user && password_verify($password, $user['password'])) {
        
        
        session_regenerate_id(true);
        
        
        $_SESSION['user_id']   = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email']     = $user['email'];
        $_SESSION['role']      = $user['role'];
        
        
        if (!empty($_SESSION['guest_cart'])) {
            mergeGuestCart($pdo, $user['user_id'], $_SESSION['guest_cart']);
            unset($_SESSION['guest_cart']);
        }
        
        
        if ($user['role'] === 'admin') {
            header('Location: ' . BASE_URL . '/admin/dashboard.php');
        } else {
            $redirect = $_SESSION['redirect_after_login'] ?? BASE_URL . '/index.php';
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirect");
        }
        exit;
    } else {
        $_SESSION['error'] = 'البريد الإلكتروني أو كلمة المرور غير صحيحة';
        header('Location: ' . BASE_URL . '/customer/login.php');
        exit;
    }
} catch (PDOException $e) {
    error_log("Login Error: " . $e->getMessage());
    $_SESSION['error'] = 'حدث خطأ، يرجى المحاولة لاحقاً';
    header('Location: ' . BASE_URL . '/customer/login.php');
    exit;
}


function mergeGuestCart(PDO $pdo, int $userId, array $guestCart): void {
    $stmt = $pdo->prepare(
        "INSERT INTO cart_items (user_id, product_id, quantity) 
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE 
         quantity = quantity + VALUES(quantity)"
    );
    
    foreach ($guestCart as $productId => $quantity) {
        $stmt->execute([$userId, (int)$productId, (int)$quantity]);
    }
}