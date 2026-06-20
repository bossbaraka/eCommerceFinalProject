<?php include __DIR__ . '/../includes/navbar.php'; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرئيسية - متجر إلكتروني</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
    <main class="container">
        <section class="page-card">
            <h1>مرحباً بكم في المتجر</h1>
            <p>استعرض منتجاتنا وابدأ التسوق الآن.</p>
            <a href="<?= BASE_URL ?>/customer/products.php"><button>عرض المنتجات</button></a>
        </section>

        <section class="image-gallery">
            <h2>أشهر المنتجات لدينا</h2>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="<?= BASE_URL ?>/assets/images/products/camera.jpg" alt="كاميرا" loading="lazy">
                    <span>كاميرا عالية الجودة</span>
                </div>
                <div class="gallery-item">
                    <img src="<?= BASE_URL ?>/assets/images/products/laptop.jpg" alt="حاسوب محمول" loading="lazy">
                    <span>حواسيب محمولة مميزة</span>
                </div>
                <div class="gallery-item">
                    <img src="<?= BASE_URL ?>/assets/images/products/whatch.jpg" alt="ساعة ذكية" loading="lazy">
                    <span>ساعات ذكية أنيقة</span>
                </div>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
