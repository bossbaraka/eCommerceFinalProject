<?php

session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/customer/contact.php');
    exit;
}

$name    = trim($_POST['name']    ?? '');
$email   = trim($_POST['email']   ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($message)) {
    $_SESSION['error'] = 'يرجى ملء جميع الحقول المطلوبة';
    header('Location: ' . BASE_URL . '/customer/contact.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'البريد الإلكتروني غير صحيح';
    header('Location: ' . BASE_URL . '/customer/contact.php');
    exit;
}

try {
    $pdo  = getDBConnection();
    $stmt = $pdo->prepare(
        "INSERT INTO contacts (name, email, subject, message)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$name, $email, $subject, $message]);

    $_SESSION['success'] = 'تم إرسال رسالتك بنجاح! سنرد عليك قريباً';

} catch (PDOException $e) {
    error_log("Contact Error: " . $e->getMessage());
    $_SESSION['error'] = 'حدث خطأ، يرجى المحاولة لاحقاً';
}

header('Location: ' . BASE_URL . '/customer/contact.php');
exit;