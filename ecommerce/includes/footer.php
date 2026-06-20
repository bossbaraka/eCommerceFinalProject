<?php


$baseUrl = defined('BASE_URL') ? BASE_URL : '';
?>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer" aria-live="polite"></div>
    
    <!-- Modal Overlay -->
    <div class="modal-overlay" id="modalOverlay" role="dialog" aria-modal="true">
        <div class="modal" id="modalContent"></div>
    </div>

    <!-- الفوتر -->
    <footer class="footer" role="contentinfo">
        <div class="container">
            <div class="footer-grid">
                
                <!-- معلومات المتجر -->
                <div>
                    <div class="footer-brand">
                        <div class="footer-brand-icon">🛍️</div>
                        <span class="footer-brand-name">Vorixa Store</span>
                    </div>
                    <p class="footer-description">
                        متجرك الإلكتروني المتكامل للحصول على أحدث المنتجات 
                        بأفضل الأسعار وتوصيل سريع وموثوق لباب منزلك.
                    </p>
                    <div class="footer-social">
                        <a href="#" class="social-link" aria-label="فيسبوك">📘</a>
                        <a href="#" class="social-link" aria-label="انستغرام">📸</a>
                        <a href="#" class="social-link" aria-label="تويتر">🐦</a>
                        <a href="#" class="social-link" aria-label="واتساب">💬</a>
                    </div>
                </div>
                
                <!-- روابط سريعة -->
                <div>
                    <h3 class="footer-heading">روابط سريعة</h3>
                    <ul class="footer-links">
                        <li><a href="<?= $baseUrl ?>/index.php"             class="footer-link">الرئيسية</a></li>
                        <li><a href="<?= $baseUrl ?>/customer/products.php" class="footer-link">المنتجات</a></li>
                        <li><a href="<?= $baseUrl ?>/customer/cart.php"     class="footer-link">سلة التسوق</a></li>
                        <li><a href="<?= $baseUrl ?>/customer/contact.php"  class="footer-link">تواصل معنا</a></li>
                    </ul>
                </div>
                
                <!-- حسابي -->
                <div>
                    <h3 class="footer-heading">حسابي</h3>
                    <ul class="footer-links">
                        <li><a href="<?= $baseUrl ?>/customer/login.php"    class="footer-link">تسجيل الدخول</a></li>
                        <li><a href="<?= $baseUrl ?>/customer/register.php" class="footer-link">إنشاء حساب</a></li>
                        <li><a href="<?= $baseUrl ?>/customer/profile.php"  class="footer-link">ملفي الشخصي</a></li>
                        <li><a href="<?= $baseUrl ?>/customer/profile.php#orders" class="footer-link">طلباتي</a></li>
                    </ul>
                </div>
                
                <!-- تواصل -->
                <div>
                    <h3 class="footer-heading">تواصل معنا</h3>
                    <ul class="footer-links">
                        <li class="footer-link" style="cursor:default">
                            📍 غزة - شارع عمر المختار
                        </li>
                        <li class="footer-link" style="cursor:default">
                            📞 +970 593498909
                        </li>
                        <li class="footer-link" style="cursor:default">
                            ✉️ support@vorixa.com
                        </li>
                        <li class="footer-link" style="cursor:default">
                            🕐 السبت - الخميس: 9ص - 9م
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- الجزء السفلي -->
            <div class="footer-bottom">
                <span>© <?= date('Y') ?> Vorixa Store — جميع الحقوق محفوظة</span>
                <span>صُنع بـ ❤️ في فلسطين</span>
            </div>
        </div>
    </footer>

    <!-- JavaScript الرئيسي -->
    <script src="<?= $baseUrl ?>/assets/js/main.js"></script>
</body>
</html>