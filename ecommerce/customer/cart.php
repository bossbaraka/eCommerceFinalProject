<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';


requireLogin(BASE_URL . '/customer/login.php');

$cartItems   = [];
$cartTotal   = 0;
$taxRate     = 0.10;

try {
    $pdo = getDBConnection();

    $stmt = $pdo->prepare(
        "SELECT ci.cart_id, ci.product_id, ci.quantity,
                p.name, p.price, p.image_url, p.stock_quantity
         FROM cart_items ci
         JOIN products p ON p.product_id = ci.product_id
         WHERE ci.user_id = ?
         ORDER BY ci.added_at DESC"
    );
    $stmt->execute([getCurrentUserId()]);
    $cartItems = $stmt->fetchAll();

    foreach ($cartItems as $item) {
        $cartTotal += $item['price'] * $item['quantity'];
    }

} catch (PDOException $e) {
    error_log("Cart Page Error: " . $e->getMessage());
}

$tax        = $cartTotal * $taxRate;
$grandTotal = $cartTotal + $tax;

$pageTitle = 'سلة التسوق - Vorixa Store';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="page-hero">
    <div class="container page-hero-inner">
        <h1 class="page-hero-title">🛒 سلة المشتريات</h1>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">الرئيسية</a>
            <span class="breadcrumb-sep">←</span>
            <span class="breadcrumb-current">السلة</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">

        <?php if (empty($cartItems)): ?>
        <!-- السلة فارغة -->
        <div class="empty-state">
            <div class="empty-state-icon">🛒</div>
            <h3 class="empty-state-title">سلتك فارغة!</h3>
            <p class="empty-state-desc">لم تضف أي منتجات بعد</p>
            <a href="<?= BASE_URL ?>/customer/products.php" class="btn btn-primary btn-lg">
                🛍️ تصفح المنتجات
            </a>
        </div>

        <?php else: ?>
        <div class="cart-layout">

            <!-- جدول السلة -->
            <div class="cart-table-wrapper">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>المنتج</th>
                            <th>السعر</th>
                            <th>الكمية</th>
                            <th>الإجمالي</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                        <tr class="cart-row"
                            id="row-<?= $item['product_id'] ?>"
                            data-price="<?= $item['price'] ?>">

                            <td>
                                <div class="cart-product-info">
                                    <img src="<?= htmlspecialchars($item['image_url'] ?: BASE_URL . '/assets/images/placeholder.jpg') ?>"
                                         alt="<?= htmlspecialchars($item['name']) ?>"
                                         class="cart-product-image">
                                    <div>
                                        <div class="cart-product-name">
                                            <?= htmlspecialchars($item['name']) ?>
                                        </div>
                                        <div style="font-size:0.8rem;
                                                    color:var(--color-gray-500);
                                                    margin-top:0.25rem">
                                            الكمية المتاحة: <?= $item['stock_quantity'] ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                        
                            <td style="font-weight:700; color:var(--color-dark)">
                                ₪<?= number_format($item['price'], 2) ?>
                            </td>

            
                            <td>
                                <div class="qty-control">
                                    <button type="button"
                                            class="qty-btn"
                                            onclick="decreaseQty(<?= $item['product_id'] ?>)">
                                        −
                                    </button>
                                    <input type="number"
                                           id="qty-<?= $item['product_id'] ?>"
                                           class="qty-input"
                                           value="<?= $item['quantity'] ?>"
                                           min="1"
                                           max="<?= $item['stock_quantity'] ?>"
                                           onchange="updateCartItem(<?= $item['product_id'] ?>, this.value)">
                                    <button type="button"
                                            class="qty-btn"
                                            onclick="increaseQty(<?= $item['product_id'] ?>, <?= $item['stock_quantity'] ?>)">
                                        +
                                    </button>
                                </div>
                            </td>

                           
                            <td style="font-weight:800; color:var(--color-primary);
                                       font-size:1.1rem">
                                <span class="subtotal">
                                    ₪<?= number_format($item['price'] * $item['quantity'], 2) ?>
                                </span>
                            </td>

                            <td>
                                <button class="btn btn-danger btn-sm"
                                        onclick="removeFromCart(<?= $item['product_id'] ?>,
                                                 document.getElementById('row-<?= $item['product_id'] ?>'))"
                                        title="حذف من السلة">
                                    🗑️
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div style="padding:1.25rem 1.5rem;
                            display:flex; justify-content:space-between;
                            border-top:1px solid var(--color-gray-100)">
                    <a href="products.php" class="btn btn-outline btn-sm">
                        ← متابعة التسوق
                    </a>
                    <button onclick="if(confirm('هل تريد تفريغ السلة؟'))
                                     window.location='<?= BASE_URL ?>/actions/cart_action.php?action=clear'"
                            class="btn btn-sm"
                            style="background:var(--color-gray-100);
                                   color:var(--color-gray-600)">
                        🗑️ تفريغ السلة
                    </button>
                </div>
            </div>

            <div class="cart-summary">
                <h3 class="summary-title">📋 ملخص الطلب</h3>

                <div class="summary-row">
                    <span>المجموع الفرعي</span>
                    <span id="cartTotal">
                        ₪<?= number_format($cartTotal, 2) ?>
                    </span>
                </div>
                <div class="summary-row">
                    <span>الضريبة (10%)</span>
                    <span id="cartTax">
                        ₪<?= number_format($tax, 2) ?>
                    </span>
                </div>
                <div class="summary-row">
                    <span>التوصيل</span>
                    <span style="color:var(--color-success); font-weight:600">
                        مجاني 🚚
                    </span>
                </div>
                <div class="summary-row total">
                    <span>الإجمالي</span>
                    <span id="cartGrandTotal">
                        ₪<?= number_format($grandTotal, 2) ?>
                    </span>
                </div>

                <div style="background:var(--color-gray-100);
                            border-radius:0.75rem; padding:1rem;
                            margin:1.25rem 0; font-size:0.82rem;
                            color:var(--color-gray-600)">
                    🔒 دفع آمن ومشفّر<br>
                    ↩️ إرجاع مجاني خلال 14 يوم<br>
                    🚚 توصيل خلال 24-48 ساعة
                </div>

                <a href="<?= BASE_URL ?>/customer/checkout.php" class="btn btn-primary w-full btn-lg">
                    إتمام الشراء ←
                </a>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>