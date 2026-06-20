<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';





$products   = [];
$categories = [];
$totalCount = 0;


$search     = trim($_GET['search']      ?? '');
$categoryId = (int)($_GET['category_id'] ?? 0);
$sort       = $_GET['sort']             ?? 'newest';
$page       = max(1, (int)($_GET['page'] ?? 1));
$perPage    = 9;
$offset     = ($page - 1) * $perPage;

try {
    $pdo = getDBConnection();

    
    $stmt = $pdo->query(
        "SELECT category_id, name FROM categories ORDER BY name"
    );
    $categories = $stmt->fetchAll();

    
    $where  = ['1=1'];
    $params = [];

    if (!empty($search)) {
        $where[]  = "(p.name LIKE ? OR p.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    if ($categoryId > 0) {
        $where[]  = "p.category_id = ?";
        $params[] = $categoryId;
    }

    
    $orderBy = match($sort) {
        'price_asc'  => 'p.price ASC',
        'price_desc' => 'p.price DESC',
        'name_asc'   => 'p.name ASC',
        default      => 'p.created_at DESC',
    };

    $whereSQL = implode(' AND ', $where);

    
    $countStmt = $pdo->prepare(
        "SELECT COUNT(*) FROM products p WHERE $whereSQL"
    );
    $countStmt->execute($params);
    $totalCount = (int)$countStmt->fetchColumn();
    $totalPages = (int)ceil($totalCount / $perPage);

    
    $stmt = $pdo->prepare(
        "SELECT p.product_id, p.name, p.price, p.image_url,
                p.stock_quantity, c.name AS category_name
         FROM products p
         LEFT JOIN categories c ON c.category_id = p.category_id
         WHERE $whereSQL
         ORDER BY $orderBy
         LIMIT $perPage OFFSET $offset"
    );
    $stmt->execute($params);
    $products = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Products Error: " . $e->getMessage());
}

$pageTitle = 'المنتجات - Vorixa Store';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<!-- رأس الصفحة -->
<div class="page-hero">
    <div class="container page-hero-inner">
        <h1 class="page-hero-title">🛍️ جميع المنتجات</h1>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">الرئيسية</a>
            <span class="breadcrumb-sep">←</span>
            <span class="breadcrumb-current">المنتجات</span>
        </div>
    </div>
</div>

<!-- شريط الفلترة -->
<div class="filter-bar">
    <div class="container">
        <form method="GET" action="<?= BASE_URL ?>/customer/products.php" id="filterForm">
            <div class="filter-inner">

                <!-- الفئات -->
                <div class="category-pills">
                    <a href="<?= BASE_URL ?>/customer/products.php"
                       class="category-pill <?= $categoryId === 0 ? 'active' : '' ?>">
                        الكل
                    </a>
                    <?php foreach ($categories as $cat): ?>
                    <a href="<?= BASE_URL ?>/customer/products.php?category_id=<?= $cat['category_id'] ?>&sort=<?= htmlspecialchars($sort) ?>&search=<?= urlencode($search) ?>"
                       class="category-pill <?= $categoryId === (int)$cat['category_id'] ? 'active' : '' ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- البحث والترتيب -->
                <div style="display:flex; gap:0.75rem; align-items:center">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="🔍 ابحث..."
                           value="<?= htmlspecialchars($search) ?>"
                           style="width:180px; padding:0.5rem 0.85rem; border-radius:50px"
                           onchange="this.form.submit()">

                    <select name="sort"
                            class="sort-select"
                            onchange="this.form.submit()"
                            id="sortFilter">
                        <option value="newest"     <?= $sort === 'newest'     ? 'selected' : '' ?>>الأحدث</option>
                        <option value="price_asc"  <?= $sort === 'price_asc'  ? 'selected' : '' ?>>السعر: الأقل</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>السعر: الأعلى</option>
                        <option value="name_asc"   <?= $sort === 'name_asc'   ? 'selected' : '' ?>>اسم المنتج</option>
                    </select>

                    <!-- حقول مخفية للحفاظ على الفلاتر -->
                    <input type="hidden" name="category_id" value="<?= $categoryId ?>">
                </div>
            </div>
        </form>
    </div>
</div>

<!-- المنتجات -->
<section class="section">
    <div class="container">

        <!-- معلومات النتائج -->
        <div style="display:flex; justify-content:space-between;
                    align-items:center; margin-bottom:1.5rem">
            <p style="color:var(--color-gray-600); font-size:0.9rem">
                <?php if (!empty($search)): ?>
                    نتائج البحث عن "<strong><?= htmlspecialchars($search) ?></strong>":
                <?php endif; ?>
                <strong><?= $totalCount ?></strong> منتج
            </p>

            <?php if (!empty($search) || $categoryId > 0): ?>
            <a href="<?= BASE_URL ?>/customer/products.php"
               class="btn btn-outline btn-sm">
                ✕ مسح الفلاتر
            </a>
            <?php endif; ?>
        </div>

        <!-- شبكة المنتجات -->
        <?php if (empty($products)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">🔍</div>
            <h3 class="empty-state-title">لا توجد منتجات</h3>
            <p class="empty-state-desc">
                <?= !empty($search) ? 'لم يتم العثور على نتائج لبحثك' : 'لا توجد منتجات في هذه الفئة حالياً' ?>
            </p>
            <a href="<?= BASE_URL ?>/customer/products.php" class="btn btn-primary">عرض جميع المنتجات</a>
        </div>

        <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
            <article class="product-card">

                <?php if ($product['stock_quantity'] <= 5 && $product['stock_quantity'] > 0): ?>
                <div class="product-badge">آخر القطع!</div>
                <?php elseif ($product['stock_quantity'] === 0): ?>
                <div class="product-badge out-of-stock">نفد المخزون</div>
                <?php endif; ?>

                <div class="product-image-wrapper">
                    <a href="<?= BASE_URL ?>/customer/product-detail.php?id=<?= $product['product_id'] ?>">
                        <img src="<?= htmlspecialchars($product['image_url'] ?: BASE_URL . '/assets/images/placeholder.jpg') ?>"
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             loading="lazy">
                    </a>
                </div>

                <div class="product-body">
                    <?php if ($product['category_name']): ?>
                    <span class="product-category">
                        <?= htmlspecialchars($product['category_name']) ?>
                    </span>
                    <?php endif; ?>

                    <h3 class="product-name">
                        <a href="<?= BASE_URL ?>/customer/product-detail.php?id=<?= $product['product_id'] ?>">
                            <?= htmlspecialchars($product['name']) ?>
                        </a>
                    </h3>

                    <div class="product-price-row">
                        <div class="product-price">
                            <span class="currency">₪</span>
                            <?= number_format($product['price'], 2) ?>
                        </div>
                        <span class="product-stock <?= $product['stock_quantity'] <= 5 ? 'low' : '' ?>">
                            <?php if ($product['stock_quantity'] > 10): ?>
                                ✅ متوفر
                            <?php elseif ($product['stock_quantity'] > 0): ?>
                                ⚠️ <?= $product['stock_quantity'] ?> قطعة
                            <?php else: ?>
                                ❌ نفد
                            <?php endif; ?>
                        </span>
                    </div>

                    <div class="product-actions">
                        <a href="product-detail.php?id=<?= $product['product_id'] ?>"
                           class="btn btn-outline btn-sm">
                            التفاصيل
                        </a>

                        <?php if ($product['stock_quantity'] > 0): ?>
                        <button class="btn btn-primary btn-sm"
                                onclick="addToCart(<?= $product['product_id'] ?>, 1, this)">
                            🛒 أضف
                        </button>
                        <?php else: ?>
                        <button class="btn btn-sm" disabled
                                style="background:var(--color-gray-200);
                                       color:var(--color-gray-500);
                                       cursor:not-allowed; flex:1">
                            نفد المخزون
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div style="display:flex; justify-content:center;
                    gap:0.5rem; margin-top:3rem; flex-wrap:wrap">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>&sort=<?= htmlspecialchars($sort) ?>&category_id=<?= $categoryId ?>&search=<?= urlencode($search) ?>"
               style="width:40px; height:40px; border-radius:50%;
                      display:flex; align-items:center; justify-content:center;
                      font-weight:700; font-size:0.9rem; text-decoration:none;
                      background:<?= $i === $page ? 'var(--color-primary)' : 'var(--color-white)' ?>;
                      color:<?= $i === $page ? 'var(--color-dark)' : 'var(--color-gray-600)' ?>;
                      border:1.5px solid <?= $i === $page ? 'var(--color-primary)' : 'var(--color-gray-300)' ?>;
                      transition:all 0.2s">
                <?= $i ?>
            </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>