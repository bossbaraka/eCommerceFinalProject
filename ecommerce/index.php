<?php


session_start();
require_once 'config/database.php';
require_once 'includes/auth.php';

$docRoot  = realpath($_SERVER['DOCUMENT_ROOT']);
$siteRoot = realpath(__DIR__);
$docRoot  = str_replace('\\', '/', $docRoot);
$siteRoot = str_replace('\\', '/', $siteRoot);
$baseUrl  = str_replace($docRoot, '', $siteRoot);
$baseUrl  = $baseUrl === '' ? '' : '/' . ltrim($baseUrl, '/');





$featuredProducts = [];
$categories       = [];
$errorMessage     = null;

try {
    $pdo = getDBConnection();
    
    
    $stmt = $pdo->query(
        "SELECT p.product_id, p.name, p.price, p.image_url, 
                p.stock_quantity, c.name AS category_name
         FROM products p
         LEFT JOIN categories c ON c.category_id = p.category_id
         WHERE p.stock_quantity > 0
         ORDER BY p.created_at DESC
         LIMIT 6"
    );
    $featuredProducts = $stmt->fetchAll();
    
    
    $stmt = $pdo->query(
        "SELECT c.category_id, c.name,
                COUNT(p.product_id) AS product_count
         FROM categories c
         LEFT JOIN products p ON p.category_id = c.category_id
         GROUP BY c.category_id
         ORDER BY product_count DESC"
    );
    $categories = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Home Page Error: " . $e->getMessage());
    $errorMessage = 'تعذر تحميل البيانات';
}





$pageTitle = 'Vorixa Store - تسوق أفضل المنتجات الإلكترونية';
$metaDesc  = 'أفضل المنتجات الإلكترونية بأسعار تنافسية مع توصيل سريع';

require_once 'includes/header.php';
require_once 'includes/navbar.php';


$successMsg = $_SESSION['success'] ?? null;
$errorMsg   = $_SESSION['error']   ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>

<!-- Flash Messages (مخفية - تُعرض بـ JS) -->
<?php if ($successMsg): ?>
<div data-flash="success" data-message="<?= htmlspecialchars($successMsg) ?>"></div>
<?php endif; ?>

<?php if ($errorMsg): ?>
<div data-flash="error" data-message="<?= htmlspecialchars($errorMsg) ?>"></div>
<?php endif; ?>

<!-- ============================================
     HERO SECTION
     ============================================ -->
<section class="hero" aria-label="قسم الترحيب">
    <div class="hero-dots" aria-hidden="true"></div>
    
    <div class="container">
        <div class="hero-inner">
            
            <!-- نص الـ Hero -->
            <div class="hero-content">
                <div class="hero-badge">
                    ⭐ وصل حديثاً — عروض حصرية
                </div>
                
                <h1 class="hero-title">
                    تسوق أحدث<br>
                    <span class="highlight">الأجهزة والإلكترونيات</span>
                </h1>
                
                <p class="hero-subtitle">
                    عروض حصرية وجودة مضمونة — توصيل سريع وأسعار 
                    تنافسية لا تُقاوم. اكتشف عالماً من التقنية!
                </p>
                
                <div class="hero-cta">
                    <a href="<?= $baseUrl ?>/customer/products.php" class="btn btn-primary btn-lg">
                        🛍️ تسوق الآن
                    </a>
                    <a href="<?= $baseUrl ?>/customer/contact.php" class="btn btn-outline-white btn-lg">
                        تواصل معنا
                    </a>
                </div>
                
                <!-- الإحصاءات -->
                <div class="hero-stats">
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">
                            <?= count($featuredProducts) ?>+
                        </span>
                        <span class="hero-stat-label">منتج متاح</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">
                            <?= count($categories) ?>
                        </span>
                        <span class="hero-stat-label">فئة منتجات</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">24/7</span>
                        <span class="hero-stat-label">دعم مستمر</span>
                    </div>
                </div>
            </div>
            
            <!-- صورة الـ Hero -->
            <div class="hero-image-wrapper" aria-hidden="true">
                <div class="hero-image-container">
                    <div class="hero-image-card">
                        <img src="<?= $baseUrl ?>/assets/images/products/E-commerce.jpg" 
                             alt="منتجات Vorixa Store"
                             loading="eager">
                    </div>
                  
                    <!-- بطاقات عائمة -->
                    <div class="floating-card floating-card-1">
                        <div class="floating-card-icon">🚚</div>
                        <div class="floating-card-text">
                            <span class="floating-card-title">توصيل مجاني</span>
                            <span class="floating-card-sub">للطلبات +200₪</span>
                        </div>
                    </div>
                    
                    <div class="floating-card floating-card-2">
                        <div class="floating-card-icon">🔒</div>
                        <div class="floating-card-text">
                            <span class="floating-card-title">دفع آمن 100%</span>
                            <span class="floating-card-sub">بيانات مشفّرة</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     FEATURES SECTION
     ============================================ -->
<section class="features-section" aria-label="مميزات المتجر">
    <div class="container">
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">🚚</div>
                <h3 class="feature-title">توصيل سريع</h3>
                <p class="feature-desc">نوصل طلبك في 24-48 ساعة لجميع مناطق فلسطين</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🔒</div>
                <h3 class="feature-title">دفع آمن</h3>
                <p class="feature-desc">بياناتك محمية بأحدث تقنيات التشفير SSL</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">↩️</div>
                <h3 class="feature-title">إرجاع مجاني</h3>
                <p class="feature-desc">ضمان استرداد كامل خلال 14 يوماً من الاستلام</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">💬</div>
                <h3 class="feature-title">دعم 24/7</h3>
                <p class="feature-desc">فريقنا متاح دائماً للإجابة على استفساراتك</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     FEATURED PRODUCTS SECTION
     ============================================ -->
<section class="section" aria-label="المنتجات المميزة">
    <div class="container">
        
        <div class="text-center mb-8">
            <h2 class="section-title">⭐ منتجات مميزة</h2>
            <p class="section-subtitle">اكتشف أحدث وأفضل المنتجات المختارة لك</p>
        </div>
        
        <?php if ($errorMessage): ?>
        <div class="alert alert-warning">
            <span class="alert-icon">⚠️</span>
            <span><?= htmlspecialchars($errorMessage) ?></span>
        </div>
        
        <?php elseif (empty($featuredProducts)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📦</div>
            <h3 class="empty-state-title">لا توجد منتجات حالياً</h3>
            <p class="empty-state-desc">سيتم إضافة منتجات قريباً</p>
        </div>
        
        <?php else: ?>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
            <article class="product-card" 
                     itemscope 
                     itemtype="https://schema.org/Product">
                
                <!-- شارة المنتج -->
                <?php if ($product['stock_quantity'] <= 5): ?>
                <div class="product-badge">
                    <?= $product['stock_quantity'] > 0 ? 'آخر القطع' : 'نفد المخزون' ?>
                </div>
                <?php endif; ?>
                
                <!-- صورة المنتج -->
                <div class="product-image-wrapper">
                    <a href="<?= $baseUrl ?>/customer/product-detail.php?id=<?= $product['product_id'] ?>">
                        <img src="<?= htmlspecialchars($product['image_url'] ?: $baseUrl . '/assets/images/placeholder.jpg') ?>"
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             loading="lazy"
                             itemprop="image">
                    </a>
                    
                    <!-- أيقونات التفاعل السريع -->
                    <div class="product-actions-quick" aria-hidden="true">
                        <a href="<?= $baseUrl ?>/customer/product-detail.php?id=<?= $product['product_id'] ?>" 
                           class="quick-action-btn" 
                           title="عرض التفاصيل">
                            👁️
                        </a>
                    </div>
                </div>
                
                <!-- محتوى البطاقة -->
                <div class="product-body">
                    <?php if ($product['category_name']): ?>
                    <span class="product-category" itemprop="category">
                        <?= htmlspecialchars($product['category_name']) ?>
                    </span>
                    <?php endif; ?>
                    
                    <h3 class="product-name" itemprop="name">
                        <a href="<?= $baseUrl ?>/customer/product-detail.php?id=<?= $product['product_id'] ?>">
                            <?= htmlspecialchars($product['name']) ?>
                        </a>
                    </h3>
                    
                    <div class="product-price-row">
                        <div class="product-price" itemprop="price">
                            <span class="currency">₪</span>
                            <?= number_format($product['price'], 2) ?>
                        </div>
                        <span class="product-stock <?= $product['stock_quantity'] <= 5 ? 'low' : '' ?>">
                            <?php if ($product['stock_quantity'] > 10): ?>
                                متوفر
                            <?php elseif ($product['stock_quantity'] > 0): ?>
                                <?= $product['stock_quantity'] ?> قطعة متبقية
                            <?php else: ?>
                                نفد المخزون
                            <?php endif; ?>
                        </span>
                    </div>
                    
                    <!-- أزرار البطاقة -->
                    <div class="product-actions">
                        <a href="<?= $baseUrl ?>/customer/product-detail.php?id=<?= $product['product_id'] ?>"
                           class="btn btn-outline btn-sm">
                            التفاصيل
                        </a>
                        
                        <?php if ($product['stock_quantity'] > 0): ?>
                        <button class="btn btn-primary btn-sm"
                                onclick="addToCart(<?= $product['product_id'] ?>, 1, this)"
                                <?= $product['stock_quantity'] <= 0 ? 'disabled' : '' ?>>
                            🛒 أضف للسلة
                        </button>
                        <?php else: ?>
                        <button class="btn btn-sm" disabled 
                                style="background:var(--color-gray-200); color:var(--color-gray-500); cursor:not-allowed;">
                            نفد المخزون
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        
        <!-- زر عرض الكل -->
        <div class="text-center mt-8">
            <a href="<?= $baseUrl ?>/customer/products.php" class="btn btn-dark btn-lg">
                عرض جميع المنتجات ←
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============================================
     CATEGORIES SECTION
     ============================================ -->
<?php if (!empty($categories)): ?>
<section class="section bg-white" aria-label="الفئات">
    <div class="container">
        <div class="text-center mb-8">
            <h2 class="section-title">🗂️ تصفح حسب الفئة</h2>
        </div>
        <div class="category-pills" style="justify-content:center; gap:1rem;">
            <?php foreach ($categories as $cat): ?>
            <a href="<?= $baseUrl ?>/customer/products.php?category_id=<?= $cat['category_id'] ?>"
               class="category-pill">
                <?= htmlspecialchars($cat['name']) ?>
                <span style="opacity:0.6; font-size:0.75rem">
                    (<?= $cat['product_count'] ?>)
                </span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>