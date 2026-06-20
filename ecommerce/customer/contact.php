<?php include __DIR__ . '/../includes/navbar.php'; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اتصل بنا - متجر إلكتروني</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
    <main class="container section contact-page">
        <section class="contact-hero">
            <div class="contact-hero-content">
                <span class="section-pretitle">اتصل بنا</span>
                <h1 class="section-title">دعنا نساعدك بسرعة واحتراف</h1>
                <p class="section-description">
                    فريق Vorixa Store جاهز للرد على استفساراتك، دعم الطلبات، والشكاوى.
                    اكتب لنا التفاصيل وسنصل إليك في أسرع وقت.
                </p>
                <a href="#contact-form" class="btn btn-outline btn-lg">أرسل رسالة الآن</a>
            </div>
        </section>

        <section class="contact-layout">
            <div class="contact-form-card">
                <div class="section-heading">
                    <span class="section-pretitle">نموذج تواصل</span>
                    <h2 class="section-title">أخبرنا بما تحتاجه</h2>
                    <p class="section-description">أكمل النموذج أدناه وسنتواصل معك عبر البريد الإلكتروني أو الهاتف في أقرب وقت.</p>
                </div>

                <form id="contact-form" action="<?= BASE_URL ?>/actions/contact_action.php" method="post" class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="name">الاسم الكامل</label>
                            <input class="form-control" type="text" id="name" name="name" placeholder="أدخل اسمك" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">البريد الإلكتروني</label>
                            <input class="form-control" type="email" id="email" name="email" placeholder="name@example.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="subject">موضوع الرسالة</label>
                        <input class="form-control" type="text" id="subject" name="subject" placeholder="مثلاً: طلب دعم، استفسار عن المنتج" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="message">نص الرسالة</label>
                        <textarea class="form-control" id="message" name="message" rows="7" placeholder="كيف يمكننا مساعدتك؟" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">إرسال الرسالة</button>
                </form>
            </div>

            <aside class="contact-info-card">
                <div class="contact-info-title">معلومات التواصل</div>
                <div class="contact-info-items">
                    <div class="contact-info-item">
                        <div class="contact-info-icon">📍</div>
                        <div>
                            <div class="contact-info-label">العنوان</div>
                            <div class="contact-info-value">غزة - شارع عمر المختار، فلسطين</div>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">📞</div>
                        <div>
                            <div class="contact-info-label">الهاتف</div>
                            <div class="contact-info-value">+970 593498909</div>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">✉️</div>
                        <div>
                            <div class="contact-info-label">البريد الإلكتروني</div>
                            <div class="contact-info-value">support@vorixa.com</div>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">⏰</div>
                        <div>
                            <div class="contact-info-label">ساعات العمل</div>
                            <div class="contact-info-value">السبت - الخميس: 9ص - 9م</div>
                        </div>
                    </div>
                </div>
            </aside>
        </section>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
