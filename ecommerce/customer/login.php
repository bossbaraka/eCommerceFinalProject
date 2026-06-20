<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';


if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error   = $_SESSION['error']   ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error'], $_SESSION['success']);

$pageTitle = 'تسجيل الدخول - Vorixa Store';
require_once '../includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">

        <div class="auth-card-header">
            <div class="auth-logo">🛍️</div>
            <h1 class="auth-title">مرحباً بعودتك</h1>
            <p class="auth-subtitle">سجّل دخولك للمتابعة</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger">
            <span class="alert-icon">❌</span>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="alert alert-success">
            <span class="alert-icon">✅</span>
            <span><?= htmlspecialchars($success) ?></span>
        </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/actions/login_action.php"
              method="POST"
              onsubmit="return validateForm('loginForm')"
              id="loginForm"
              novalidate>

            <div class="form-group">
                <label class="form-label" for="email">
                    البريد الإلكتروني
                    <span class="required">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control"
                       placeholder="example@email.com"
                       required
                       autocomplete="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">
                    كلمة المرور
                    <span class="required">*</span>
                </label>
                <div style="position:relative">
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="أدخل كلمة المرور"
                           required
                           autocomplete="current-password"
                           style="padding-left: 3rem">
                    <button type="button"
                            onclick="togglePassword('password')"
                            style="position:absolute; left:0.75rem; top:50%;
                                   transform:translateY(-50%); background:none;
                                   border:none; cursor:pointer; font-size:1.1rem;"
                            aria-label="إظهار كلمة المرور">
                        👁️
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-full" style="margin-top:1rem">
                تسجيل الدخول ←
            </button>
        </form>

        <div class="auth-divider">أو</div>

        <p style="text-align:center; color:var(--color-gray-600); font-size:0.9rem">
            ليس لديك حساب؟
            <a href="<?= BASE_URL ?>/customer/register.php"
               style="color:var(--color-primary); font-weight:700">
                سجّل الآن
            </a>
        </p>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    field.type  = field.type === 'password' ? 'text' : 'password';
}
</script>

<?php require_once '../includes/footer.php'; ?>