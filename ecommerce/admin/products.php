<?php include __DIR__ . '/../includes/auth.php'; requireLogin(); include __DIR__ . '/../includes/navbar.php'; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المنتجات - متجر إلكتروني</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main class="container">
        <section class="page-card">
            <h1>المنتجات</h1>
            <table class="table">
                <thead>
                    <tr>
                        <th>الرقم</th>
                        <th>اسم المنتج</th>
                        <th>السعر</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>منتج تجريبي</td>
                        <td>100</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
