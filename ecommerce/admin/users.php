<?php include __DIR__ . '/../includes/auth.php'; requireLogin(); include __DIR__ . '/../includes/navbar.php'; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المستخدمون - متجر إلكتروني</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main class="container">
        <section class="page-card">
            <h1>المستخدمون</h1>
            <table class="table">
                <thead>
                    <tr>
                        <th>الرقم</th>
                        <th>الاسم</th>
                        <th>البريد</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>مستخدم تجريبي</td>
                        <td>user@example.com</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
