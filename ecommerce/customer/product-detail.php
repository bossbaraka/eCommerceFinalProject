<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';


$productId = (int)($_GET['id'] ?? 0);

if ($productId <= 0) {
    header('Location: products.php');
    exit;
}

$product        = null;
$relatedProducts = [];

try {
    $pdo = getDBConnection();

    
    $stmt = $pdo->prepare(
        "SELECT p.*, c.name AS category_name
         FROM products p
         LEFT JOIN categories c ON c.category_id = p.category_id
         WHERE p.product_id = ?
         LIMIT 1"
    );
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product) {
        header('Location: products.php');
        exit;
    }

    
    $stmt = $pdo->prepare(
        "SELECT product_id, name, price, image_url
         FROM products
         WHERE category_id = ? AND product_id != ?
         LIMIT 4"
    );
    $stmt->execute([$product['category_id'], $productId]);
    $relatedProducts = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Product Detail Error: " . $e->getMessage());
    header('Location: products.php');
    exit;
}

$pageTitle = htmlspecialchars($product['name']) . ' - Vorixa Store';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<!-- رأس الصفحة -->
<div class="page-hero">
    <div class="container page-hero-inner">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">الرئيسية</a>
            <span class="breadcrumb-sep">←</span>
            <a href="<?= BASE_URL ?>/customer/products.php">المنتجات</a>
            <span class="breadcrumb-sep">←</span>
            <?php if ($product['category_name']): ?>
            <a href="<?= BASE_URL ?>/customer/products.php?category_id=<?= $product['category_id'] ?>">
                <?= htmlspecialchars($product['category_name']) ?>
            </a>
            <span class="breadcrumb-sep">←</span>
            <?php endif; ?>
            <span class="breadcrumb-current">
                <?= htmlspecialchars($product['name']) ?>
            </span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">

       
        <div class="product-detail-layout">

            
            <div class="product-detail-image-wrapper">
                <img src="<?= htmlspecialchars($product['image_url'] ?: BASE_URL . '/assets/images/placeholder.jpg') ?>"
                     alt="<?= htmlspecialchars($product['name']) ?>"
                     class="product-detail-main-image">
            </div>

           
            <div class="product-detail-info">

                <?php if ($product['category_name']): ?>
                <div class="product-detail-category">
                    📁 <?= htmlspecialchars($product['category_name']) ?>
                </div>
                <?php endif; ?>

                <h1 class="product-detail-title">
                    <?= htmlspecialchars($product['name']) ?>
                </h1>

                <div class="product-detail-price">
                    <span class="currency">₪</span>
                    <?= number_format($product['price'], 2) ?>
                </div>

               
                <?php if ($product['description']): ?>
                <p style="color:var(--color-gray-600);
                           line-height:1.9; margin-bottom:1.5rem">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </p>
                <?php endif; ?>

                <div class="product-detail-divider"></div>

              
                <div class="product-detail-meta">
                    <div class="meta-item">
                        <div class="meta-label">الحالة</div>
                        <div class="meta-value" style="
                            color:<?= $product['stock_quantity'] > 0
                                  ? 'var(--color-success)'
                                  : 'var(--color-danger)' ?>">
                            <?= $product['stock_quantity'] > 0
                                ? '✅ متوفر في المخزون'
                                : '❌ نفد المخزون' ?>
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">الكمية المتاحة</div>
                        <div class="meta-value">
                            <?= $product['stock_quantity'] ?> قطعة
                        </div>
                    </div>
                </div>

             
                <?php if ($product['stock_quantity'] > 0): ?>
                <div style="margin-bottom:1.5rem">
                    <label class="form-label">الكمية:</label>
                    <div class="qty-control">
                        <button type="button"
                                class="qty-btn"
                                onclick="setDetailQty('dec', <?= $product['stock_quantity'] ?>)">
                            −
                        </button>
                        <input type="number"
                               id="detailQty"
                               class="qty-input"
                               value="1"
                               min="1"
                               max="<?= $product['stock_quantity'] ?>">
                        <button type="button"
                                class="qty-btn"
                                onclick="setDetailQty('inc', <?= $product['stock_quantity'] ?>)">
                            +
                        </button>
                    </div>
                </div>

                <div class="product-detail-actions">
                    <button class="btn btn-primary btn-lg"
                            onclick="addToCartWithQty(<?= $product['product_id'] ?>, this)"
                            style="flex:1">
                        🛒 أضف إلى السلة
                    </button>
                    <a href="<?= BASE_URL ?>/customer/cart.php" class="btn btn-dark btn-lg">
                        الذهاب للسلة
                    </a>
                </div>

                <?php else: ?>
                <div class="alert alert-danger">
                    <span class="alert-icon">❌</span>
                    <span>عذراً، هذا المنتج غير متوفر حالياً</span>
                </div>
                <?php endif; ?>

                <div class="product-detail-divider"></div>

                <div style="display:flex; flex-direction:column; gap:0.75rem">
                    <div style="display:flex; align-items:center;
                                gap:0.75rem; color:var(--color-gray-600);
                                font-size:0.9rem">
                        🚚 <span>توصيل سريع خلال 24-48 ساعة</span>
                    </div>
                    <div style="display:flex; align-items:center;
                                gap:0.75rem; color:var(--color-gray-600);
                                font-size:0.9rem">
                        ↩️ <span>إرجاع مجاني خلال 14 يوم</span>
                    </div>
                    <div style="display:flex; align-items:center;
                                gap:0.75rem; color:var(--color-gray-600);
                                font-size:0.9rem">
                        🔒 <span>دفع آمن ومشفّر</span>
                    </div>
                </div>

                <div class="product-detail-divider"></div>

                <a href="<?= BASE_URL ?>/customer/products.php"
                   style="color:var(--color-primary); font-weight:600;
                          display:flex; align-items:center; gap:0.5rem">
                    ← العودة إلى المنتجات
                </a>
            </div>
        </div>
        <?php if (!empty($relatedProducts)): ?>
        <div style="margin-top:4rem">
            <h2 class="section-title" style="margin-bottom:2rem">
                منتجات مشابهة
            </h2>
            <div class="products-grid"
                 style="grid-template-columns:repeat(auto-fill,minmax(220px,1fr))">
                <?php foreach ($relatedProducts as $related): ?>
                <article class="product-card">
                    <div class="product-image-wrapper">
                        <a href="product-detail.php?id=<?= $related['product_id'] ?>">
                            <img src="<?= htmlspecialchars($related['image_url'] ?: '../assets/images/placeholder.jpg') ?>"
                                 alt="<?= htmlspecialchars($related['name']) ?>"
                                 loading="lazy">
                        </a>
                    </div>
                    <div class="product-body">
                        <h3 class="product-name">
                            <a href="product-detail.php?id=<?= $related['product_id'] ?>">
                                <?= htmlspecialchars($related['name']) ?>
                            </a>
                        </h3>
                        <div class="product-price">
                            <span class="currency">₪</span>
                            <?= number_format($related['price'], 2) ?>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>

<script>
function addToCartWithQty(productId, btn) {
    const qty = parseInt(document.getElementById('detailQty').value) || 1;
    addToCart(productId, qty, btn);
}
</script>

<?php require_once '../includes/footer.php'; ?>