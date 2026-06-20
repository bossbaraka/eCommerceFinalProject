<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

requireLogin(BASE_URL . '/customer/login.php');

$userId  = getCurrentUserId();
$user    = null;
$orders  = [];
$success = $_SESSION['success'] ?? null;
$error   = $_SESSION['error']   ?? null;
unset($_SESSION['success'], $_SESSION['error']);

try {
    $pdo = getDBConnection();

    
    $stmt = $pdo->prepare(
        "SELECT user_id, full_name, email, phone, address, created_at
         FROM users WHERE user_id = ?"
    );
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    
    $stmt = $pdo->prepare(
        "SELECT order_id, order_date, total_amount, status
         FROM orders
         WHERE user_id = ?
         ORDER BY order_date DESC"
    );
    $stmt->execute([$userId]);
    $orders = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Profile Error: " . $e->getMessage());
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone    = trim($_POST['phone']    ?? '');
    $address  = trim($_POST['address']  ?? '');

    if (empty($fullName)) {
        $_SESSION['error'] = 'الاسم مطلوب';
    } else {
        try {
            $stmt = $pdo->prepare(
                "UPDATE users SET full_name=?, phone=?, address=?
                 WHERE user_id=?"
            );
            $stmt->execute([$fullName, $phone, $address, $userId]);

            $_SESSION['full_name'] = $fullName;
            $_SESSION['success']   = 'تم تحديث بياناتك بنجاح ✅';
            header('Location: profile.php');
            exit;

        } catch (PDOException $e) {
            $_SESSION['error'] = 'حدث خطأ أثناء التحديث';
            header('Location: profile.php');
            exit;
        }
    }
}


function getStatusBadge(string $status): string {
    return match($status) {
        'pending'   => '<span class="badge badge-pending">⏳ قيد الانتظار</span>',
        'paid'      => '<span class="badge badge-paid">💳 مدفوع</span>',
        'shipped'   => '<span class="badge badge-shipped">🚚 تم الشحن</span>',
        'delivered' => '<span class="badge badge-delivered">✅ تم التسليم</span>',
        'cancelled' => '<span class="badge badge-cancelled">❌ ملغي</span>',
        default     => '<span class="badge">' . htmlspecialchars($status) . '</span>',
    };
}

$pageTitle = 'ملفي الشخصي - Vorixa Store';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="page-hero">
    <div class="container page-hero-inner">
        <h1 class="page-hero-title">👤 ملفي الشخصي</h1>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">الرئيسية</a>
            <span class="breadcrumb-sep">←</span>
            <span class="breadcrumb-current">الملف الشخصي</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">

        <?php if ($success): ?>
        <div class="alert alert-success mb-4">
            <span class="alert-icon">✅</span>
            <span><?= htmlspecialchars($success) ?></span>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="alert alert-danger mb-4">
            <span class="alert-icon">❌</span>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <div class="profile-layout">

            <!-- بطاقة المستخدم -->
            <div class="profile-card">
                <div class="profile-avatar">
                    <?= mb_strtoupper(mb_substr($user['full_name'] ?? 'U', 0, 1)) ?>
                </div>
                <div class="profile-name">
                    <?= htmlspecialchars($user['full_name'] ?? '') ?>
                </div>
                <div class="profile-email">
                    <?= htmlspecialchars($user['email'] ?? '') ?>
                </div>
                <div style="font-size:0.8rem; color:var(--color-gray-500);
                             margin-bottom:1.5rem">
                    عضو منذ:
                    <?= date('d/m/Y', strtotime($user['created_at'] ?? 'now')) ?>
                </div>

                <nav class="profile-nav">
                    <a href="#edit-profile" class="profile-nav-link active">
                        ✏️ تعديل البيانات
                    </a>
                    <a href="#orders" class="profile-nav-link">
                        📦 طلباتي (<?= count($orders) ?>)
                    </a>
                    <a href="<?= BASE_URL ?>/actions/logout.php"
                       class="profile-nav-link"
                       style="color:var(--color-danger)"
                       onclick="return confirm('هل تريد تسجيل الخروج؟')">
                        🚪 تسجيل الخروج
                    </a>
                </nav>
            </div>

            <!-- المحتوى الرئيسي -->
            <div style="display:flex; flex-direction:column; gap:2rem">

                <!-- تعديل البيانات -->
                <div class="bg-white rounded-xl shadow p-8" id="edit-profile">
                    <h2 style="font-size:1.25rem; font-weight:800;
                                color:var(--color-dark); margin-bottom:1.5rem">
                        ✏️ تعديل البيانات الشخصية
                    </h2>

                    <form method="POST" action="profile.php"
                          onsubmit="return validateForm('profileForm')"
                          id="profileForm">

                        <input type="hidden" name="update_profile" value="1">

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem">
                            <div class="form-group">
                                <label class="form-label">
                                    الاسم الكامل <span class="required">*</span>
                                </label>
                                <input type="text"
                                       name="full_name"
                                       class="form-control"
                                       required
                                       value="<?= htmlspecialchars($user['full_name'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">البريد الإلكتروني</label>
                                <input type="email"
                                       class="form-control"
                                       value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                                       readonly
                                       style="background:var(--color-gray-100)">
                                <small style="color:var(--color-gray-500); font-size:0.78rem">
                                    لا يمكن تغيير البريد الإلكتروني
                                </small>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">رقم الهاتف</label>
                            <input type="tel"
                                   name="phone"
                                   class="form-control"
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                                   placeholder="+970 XXX XXX XXX">
                        </div>

                        <div class="form-group">
                            <label class="form-label">العنوان</label>
                            <textarea name="address"
                                      class="form-control"
                                      rows="3"
                                      placeholder="عنوانك الكامل..."><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            💾 حفظ التغييرات
                        </button>
                    </form>
                </div>

                <!-- سجل الطلبات -->
                <div class="bg-white rounded-xl shadow overflow-hidden" id="orders">
                    <div style="padding:1.25rem 1.5rem;
                                border-bottom:1px solid var(--color-gray-200)">
                        <h2 style="font-size:1.25rem; font-weight:800;
                                    color:var(--color-dark)">
                            📦 سجل الطلبات
                        </h2>
                    </div>

                    <?php if (empty($orders)): ?>
                    <div class="empty-state" style="padding:3rem">
                        <div class="empty-state-icon">📦</div>
                        <p class="empty-state-title">لا توجد طلبات بعد</p>
                        <a href="<?= BASE_URL ?>/customer/products.php" class="btn btn-primary">
                            ابدأ التسوق الآن
                        </a>
                    </div>

                    <?php else: ?>
                    <div style="overflow-x:auto">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th># الطلب</th>
                                    <th>التاريخ</th>
                                    <th>الإجمالي</th>
                                    <th>الحالة</th>
                                    <th>التفاصيل</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>
                                        <strong style="color:var(--color-primary)">
                                            #<?= $order['order_id'] ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <?= date('d/m/Y', strtotime($order['order_date'])) ?>
                                    </td>
                                    <td style="font-weight:700">
                                        ₪<?= number_format($order['total_amount'], 2) ?>
                                    </td>
                                    <td>
                                        <?= getStatusBadge($order['status']) ?>
                                    </td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/customer/order_detail.php?id=<?= $order['order_id'] ?>"
                                           class="btn btn-outline btn-sm">
                                            عرض
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>