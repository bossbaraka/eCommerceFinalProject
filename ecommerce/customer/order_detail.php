<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin(BASE_URL . '/customer/login.php');

$orderId = (int)($_GET['id'] ?? 0);
if ($orderId <= 0) {
    header('Location: ' . BASE_URL . '/customer/profile.php');
    exit;
}

$userId = getCurrentUserId();
$order  = null;
$items  = [];

try {
    $pdo = getDBConnection();

    $stmt = $pdo->prepare(
        "SELECT order_id, order_date, total_amount, shipping_address, status
         FROM orders
         WHERE order_id = ? AND user_id = ?");
    $stmt->execute([$orderId, $userId]);
    $order = $stmt->fetch();

    if (!$order) {
        header('Location: ' . BASE_URL . '/customer/profile.php');
        exit;
    }

    $stmt = $pdo->prepare(
        "SELECT oi.product_id, oi.quantity, oi.unit_price, p.name, p.image_url
         FROM order_items oi
         JOIN products p ON p.product_id = oi.product_id
         WHERE oi.order_id = ?");
    $stmt->execute([$orderId]);
    $items = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Order Detail Error: ' . $e->getMessage());
    header('Location: ' . BASE_URL . '/customer/profile.php');
    exit;
}

$pageTitle = 'تفاصيل الطلب - Vorixa Store';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="page-hero">
    <div class="container page-hero-inner">
        <h1 class="page-hero-title">📦 تفاصيل الطلب</h1>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">الرئيسية</a>
            <span class="breadcrumb-sep">←</span>
            <a href="<?= BASE_URL ?>/customer/profile.php">ملفي</a>
            <span class="breadcrumb-sep">←</span>
            <span class="breadcrumb-current">تفاصيل الطلب</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="order-details-card">
            <h2>طلب رقم #<?= htmlspecialchars($order['order_id']) ?></h2>
            <div class="order-meta-row">
                <span>التاريخ: <?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></span>
                <span>الحالة: <?= htmlspecialchars($order['status']) ?></span>
            </div>

            <div class="order-section">
                <h3>تفاصيل الشحن</h3>
                <p><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
            </div>

            <div class="order-section">
                <h3>عناصر الطلب</h3>
                <ul class="order-items-list">
                    <?php foreach ($items as $item): ?>
                    <li>
                        <span><?= htmlspecialchars($item['name']) ?></span>
                        <span>×<?= $item['quantity'] ?></span>
                        <span>₪<?= number_format($item['unit_price'], 2) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="order-summary-row">
                <span>المبلغ الإجمالي</span>
                <strong>₪<?= number_format($order['total_amount'], 2) ?></strong>
            </div>

            <div style="margin-top:1.5rem; display:flex; gap:1rem; flex-wrap:wrap">
                <a href="<?= BASE_URL ?>/customer/order_confirmation.php?id=<?= $order['order_id'] ?>" class="btn btn-outline btn-sm">
                    صفحة التأكيد
                </a>
                <a href="<?= BASE_URL ?>/customer/profile.php" class="btn btn-primary btn-sm">
                    العودة إلى ملفي
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
