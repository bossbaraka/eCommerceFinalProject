<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}


$errors  = $_SESSION['errors']   ?? [];
$oldData = $_SESSION['old_data'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_data']);

$pageTitle = 'إنشاء حساب - Vorixa Store';
require_once '../includes/header.php';
?>

<div class="auth-page" style="padding: 2rem 1rem">
    <div class="auth-card" style="max-width:560px">

        <div class="auth-card-header">
            <div class="auth-logo">🛍️</div>
            <h1 class="auth-title">إنشاء حساب جديد</h1>
            <p class="auth-subtitle">انضم إلى آلاف العملاء السعداء</p>
        </div>

        <!-- عرض الأخطاء -->
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <span class="alert-icon">❌</span>
            <div class="alert-content">
                <strong>يرجى تصحيح الأخطاء التالية:</strong>
                <ul style="margin-top:0.5rem; padding-right:1.5rem">
                    <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/actions/register_action.php"
              method="POST"
              id="registerForm"
              onsubmit="return validateForm('registerForm')"
              novalidate>

            <!-- الاسم الكامل -->
            <div class="form-group">
                <label class="form-label" for="full_name">
                    الاسم الكامل <span class="required">*</span>
                </label>
                <input type="text"
                       id="full_name"
                       name="full_name"
                       class="form-control <?= in_array('الاسم', $errors) ? 'is-invalid' : '' ?>"
                       placeholder="محمد أحمد"
                       required
                       minlength="3"
                       value="<?= htmlspecialchars($oldData['fullName'] ?? '') ?>">
            </div>

            <!-- البريد الإلكتروني -->
            <div class="form-group">
                <label class="form-label" for="email">
                    البريد الإلكتروني <span class="required">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control"
                       placeholder="example@email.com"
                       required
                       autocomplete="email"
                       value="<?= htmlspecialchars($oldData['email'] ?? '') ?>">
            </div>

            <!-- صف كلمتي المرور -->
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem">
                <div class="form-group">
                    <label class="form-label" for="password">
                        كلمة المرور <span class="required">*</span>
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="8 أحرف على الأقل"
                           required
                           minlength="8"
                           autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm_password">
                        تأكيد المرور <span class="required">*</span>
                    </label>
                    <input type="password"
                           id="confirm_password"
                           name="confirm_password"
                           class="form-control"
                           placeholder="أعد كتابة المرور"
                           required
                           autocomplete="new-password">
                </div>
            </div>

            <!-- رقم الهاتف -->
            <div class="form-group">
                <label class="form-label" for="phone">رقم الهاتف</label>
                <input type="tel"
                       id="phone"
                       name="phone"
                       class="form-control"
                       placeholder="+970 XXX XXX XXX"
                       value="<?= htmlspecialchars($oldData['phone'] ?? '') ?>">
            </div>

            <!-- العنوان -->
            <div class="form-group">
                <label class="form-label" for="address">العنوان</label>
                <textarea id="address"
                          name="address"
                          class="form-control"
                          placeholder="المدينة، الشارع، رقم المبنى..."
                          rows="3"><?= htmlspecialchars($oldData['address'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-full">
                إنشاء الحساب 🎉
            </button>
        </form>

        <div class="auth-divider">أو</div>

        <p style="text-align:center; color:var(--color-gray-600); font-size:0.9rem">
            لديك حساب بالفعل؟
            <a href="<?= BASE_URL ?>/customer/login.php"
               style="color:var(--color-primary); font-weight:700">
                سجّل دخولك
            </a>
        </p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>