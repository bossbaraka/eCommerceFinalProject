<?php


session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/customer/register.php');
    exit;
}


$fullName        = trim($_POST['full_name']        ?? '');
$email           = trim($_POST['email']            ?? '');
$password        = trim($_POST['password']         ?? '');
$confirmPassword = trim($_POST['confirm_password'] ?? '');
$phone           = trim($_POST['phone']            ?? '');
$address         = trim($_POST['address']          ?? '');

$errors = [];


if (empty($fullName) || mb_strlen($fullName) < 3) {
    $errors[] = 'الاسم الكامل يجب أن يكون 3 أحرف على الأقل';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'يرجى إدخال بريد إلكتروني صحيح';
}

if (empty($password) || mb_strlen($password) < 8) {
    $errors[] = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل';
}

if ($password !== $confirmPassword) {
    $errors[] = 'كلمة المرور وتأكيدها غير متطابقتان';
}


if (!empty($errors)) {
    $_SESSION['errors']   = $errors;
    $_SESSION['old_data'] = compact('fullName', 'email', 'phone', 'address');
    header('Location: ' . BASE_URL . '/customer/register.php');
    exit;
}

try {
    $pdo = getDBConnection();
    
    
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        $_SESSION['errors'] = ['هذا البريد الإلكتروني مسجل مسبقاً'];
        header('Location: ' . BASE_URL . '/customer/register.php');
        exit;
    }
    
    
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    
    
    $stmt = $pdo->prepare(
        "INSERT INTO users (full_name, email, password, phone, address, role) 
         VALUES (?, ?, ?, ?, ?, 'customer')"
    );
    $stmt->execute([$fullName, $email, $hashedPassword, $phone, $address]);
    
    $_SESSION['success'] = 'تم إنشاء حسابك بنجاح! يمكنك تسجيل الدخول الآن';
    header('Location: ' . BASE_URL . '/customer/login.php');
    exit;
    
} catch (PDOException $e) {
    error_log("Register Error: " . $e->getMessage());
    $_SESSION['errors'] = ['حدث خطأ أثناء التسجيل، يرجى المحاولة لاحقاً'];
    header('Location: ' . BASE_URL . '/customer/register.php');
    exit;
}