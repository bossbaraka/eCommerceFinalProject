<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

requireLogin(BASE_URL . '/customer/login.php');

$userId    = getCurrentUserId();
$cartItems = [];
$total     = 0;
$user      = null;

try {
    $pdo = getDBConnection();

    
    $stmt = $pdo->prepare(
        "SELECT full_name, email, phone, address FROM users WHERE user_id = ?"
    );
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    
    $stmt = $pdo->prepare(
        "SELECT ci.quantity, p.name, p.price, p.image_url, p.stock_quantity
         FROM cart_items ci
         JOIN products p ON p.product_id = ci.product_id
         WHERE ci.user_id = ?"
    );
    $stmt->execute([$userId]);
    $cartItems = $stmt->fetchAll();

    
    if (empty($cartItems)) {
        header('Location: ' . BASE_URL . '/customer/cart.php');
        exit;
    }

    foreach ($cartItems as $item) {
        $total += $item['price'] * $item['quantity'];
    }

} catch (PDOException $e) {
    error_log("Checkout Error: " . $e->getMessage());
}

$tax        = $total * 0.10;
$grandTotal = $total + $tax;
$error      = $_SESSION['error'] ?? null;
unset($_SESSION['error']);

$pageTitle = 'إتمام الطلب - Vorixa Store';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="page-hero">
    <div class="container page-hero-inner">
        <h1 class="page-hero-title">✅ إتمام الطلب</h1>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">الرئيسية</a>
            <span class="breadcrumb-sep">←</span>
            <a href="<?= BASE_URL ?>/customer/cart.php">السلة</a>
            <span class="breadcrumb-sep">←</span>
            <span class="breadcrumb-current">إتمام الطلب</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if ($error): ?>
        <div class="alert alert-danger mb-4">
            <span class="alert-icon">❌</span>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <div style="display:grid; grid-template-columns:1fr 400px; gap:2rem; align-items:start">

            <!-- نموذج الشحن -->
            <div class="bg-white rounded-xl shadow p-8">
                <h2 style="font-size:1.3rem; font-weight:800;
                            color:var(--color-dark); margin-bottom:1.5rem">
                    📦 معلومات الشحن
                </h2>

                <form action="<?= BASE_URL ?>/actions/checkout_action.php"
                      method="POST"
                      id="checkoutForm"
                      onsubmit="return validateForm('checkoutForm')">

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem">
                        <div class="form-group">
                            <label class="form-label">الاسم الكامل</label>
                            <input type="text"
                                   class="form-control"
                                   value="<?= htmlspecialchars($user['full_name'] ?? '') ?>"
                                   readonly
                                   style="background:var(--color-gray-100)">
                        </div>
                        <div class="form-group">
                            <label class="form-label">رقم الهاتف</label>
                            <input type="text"
                                   class="form-control"
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                                   readonly
                                   style="background:var(--color-gray-100)">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="shipping_address">
                            عنوان الشحن <span class="required">*</span>
                        </label>
                        <textarea id="shipping_address"
                                  name="shipping_address"
                                  class="form-control"
                                  rows="3"
                                  required
                                  placeholder="المدينة، الشارع، رقم المبنى..."><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">طريقة الدفع</label>
                        <select class="form-control" name="payment_method">
                            <option value="cash_on_delivery">💵 الدفع عند الاستلام</option>
                            <option value="bank_transfer">🏦 تحويل بنكي</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="btn btn-primary w-full btn-lg"
                            onclick="this.disabled=true; this.textContent='⌛ جاري المعالجة...'; this.form.submit()">
                        ✅ تأكيد الطلب
                    </button>
                </form>
            </div>

            <!-- ملخص الطلب -->
            <div>
                <div class="cart-summary">
                    <h3 class="summary-title">🧾 ملخص طلبك</h3>

                    <?php foreach ($cartItems as $item): ?>
                    <div style="display:flex; align-items:center;
                                gap:0.75rem; padding:0.75rem 0;
                                border-bottom:1px solid var(--color-gray-100)">
                        <img src="<?= htmlspecialchars($item['image_url'] ?: '../assets/images/placeholder.jpg') ?>"
                             alt=""
                             style="width:50px; height:50px;
                                    object-fit:cover; border-radius:0.5rem">
                        <div style="flex:1">
                            <div style="font-weight:600; font-size:0.9rem;
                                        color:var(--color-dark)">
                                <?= htmlspecialchars($item['name']) ?>
                            </div>
                            <div style="font-size:0.8rem; color:var(--color-gray-500)">
                                الكمية: <?= $item['quantity'] ?>
                            </div>
                        </div>
                        <div style="font-weight:700; color:var(--color-primary)">
                            ₪<?= number_format($item['price'] * $item['quantity'], 2) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <div style="margin-top:1rem">
                        <div class="summary-row">
                            <span>المجموع</span>
                            <span>₪<?= number_format($total, 2) ?></span>
                        </div>
                        <div class="summary-row">
                            <span>الضريبة (10%)</span>
                            <span>₪<?= number_format($tax, 2) ?></span>
                        </div>
                        <div class="summary-row total">
                            <span>الإجمالي الكلي</span>
                            <span>₪<?= number_format($grandTotal, 2) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>