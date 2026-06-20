<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';

$baseUrl = BASE_URL;


$cartCount = 0;
if (isLoggedIn()) {
    try {
        $pdo  = getDBConnection();
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?"
        );
        $stmt->execute([getCurrentUserId()]);
        $cartCount = (int)$stmt->fetchColumn();
    } catch (Exception $e) {  }
} else {
    $cartCount = array_sum($_SESSION['guest_cart'] ?? []);
}


$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>

<nav class="navbar" role="navigation" aria-label="التنقل الرئيسي">
    <div class="container navbar-inner">
        
        <a href="<?= $baseUrl ?>/index.php" class="navbar-brand" aria-label="الصفحة الرئيسية">
       
            <div class="brand-text">
                <span class="brand-name">Vorixa<span>Store</span></span>
                
            </div>
        </a>
        
        <!-- روابط التنقل -->
        <ul class="navbar-nav" id="navMenu" role="list">
            <li>
                <a href="<?= $baseUrl ?>/index.php" 
                   class="nav-link <?= $currentPage === 'index' ? 'active' : '' ?>">
                    الرئيسية
                </a>
            </li>
            <li>
                <a href="<?= $baseUrl ?>/customer/products.php" 
                   class="nav-link <?= $currentPage === 'products' ? 'active' : '' ?>">
                    المنتجات
                </a>
            </li>
            <li>
                <a href="<?= $baseUrl ?>/customer/contact.php" 
                   class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>">
                    تواصل معنا
                </a>
            </li>
            <?php if (isAdmin()): ?>
            <li>
                <a href="<?= $baseUrl ?>/admin/dashboard.php" class="nav-link">
                    لوحة التحكم
                </a>
            </li>
            <?php endif; ?>
        </ul>
        
  
        <div class="navbar-actions">
        
            <button class="navbar-icon-btn" 
                    onclick="toggleSearch()" 
                    title="بحث" 
                    aria-label="فتح البحث">
                🔍
            </button>
            
       
            <a href="<?= $baseUrl ?>/customer/cart.php" 
               class="navbar-icon-btn" 
               title="سلة التسوق"
               aria-label="سلة التسوق (<?= $cartCount ?> عنصر)">
                🛒
                <?php if ($cartCount > 0): ?>
                <span class="cart-badge" id="cartBadge">
                    <?= min($cartCount, 99) . ($cartCount > 99 ? '+' : '') ?>
                </span>
                <?php endif; ?>
            </a>
            
            <?php if (isLoggedIn()): ?>
                <div class="user-menu">
                    <a href="<?= $baseUrl ?>/customer/profile.php" 
                       class="user-avatar"
                       title="<?= htmlspecialchars($_SESSION['full_name']) ?>"
                       aria-label="الملف الشخصي">
                        <?= mb_strtoupper(mb_substr($_SESSION['full_name'], 0, 1)) ?>
                    </a>
                </div>
                <a href="<?= $baseUrl ?>/actions/logout.php" 
                   class="btn btn-outline btn-sm"
                   onclick="return confirm('هل تريد تسجيل الخروج؟')">
                    خروج
                </a>
            <?php else: ?>
               
                <a href="<?= $baseUrl ?>/customer/login.php" class="btn btn-outline btn-sm">
                    دخول
                </a>
                <a href="<?= $baseUrl ?>/customer/register.php" class="btn btn-primary btn-sm">
                    تسجيل
                </a>
            <?php endif; ?>
            
          
            <button class="navbar-toggle" 
                    id="navToggle"
                    onclick="toggleNav()"
                    aria-expanded="false"
                    aria-controls="navMenu"
                    aria-label="فتح القائمة">
                ☰
            </button>
        </div>
    </div>
    <div class="search-section" id="searchBar" style="display:none">
        <div class="container">
            <div class="search-wrapper">
                <form class="search-form" 
                      action="<?= $baseUrl ?>/customer/products.php" 
                      method="GET" 
                      role="search">
                    <input type="text" 
                           name="search" 
                           class="search-input" 
                           placeholder="ابحث عن المنتجات..."
                           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                           autocomplete="off"
                           aria-label="البحث عن المنتجات">
                    <button type="submit" class="search-btn">
                        🔍 بحث
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>