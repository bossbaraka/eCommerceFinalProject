<?php


$pageTitle = $pageTitle ?? 'Vorixa Store';
$metaDesc  = $metaDesc  ?? 'أفضل المنتجات بأفضل الأسعار في Vorixa Store';

if (!defined('BASE_URL')) {
    $docRoot  = realpath($_SERVER['DOCUMENT_ROOT']);
    $siteRoot = realpath(__DIR__ . '/../');
    $docRoot  = str_replace('\\', '/', $docRoot);
    $siteRoot = str_replace('\\', '/', $siteRoot);
    $baseUrl  = str_replace($docRoot, '', $siteRoot);
    $baseUrl  = $baseUrl === '' ? '' : '/' . ltrim($baseUrl, '/');
} else {
    $baseUrl = BASE_URL;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">
    <meta name="theme-color" content="#F5C518">
    
    <title><?= htmlspecialchars($pageTitle) ?></title>
    
  
    <link rel="icon" type="image/png" href="<?= $baseUrl ?>/assets/images/favicon.png">
    

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Tajawal:wght@300;400;500;700;800&display=swap" 
          rel="stylesheet">
    
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
    <script>window.BASE_URL = '<?= $baseUrl ?>';</script>
    
    <meta property="og:title"       content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($metaDesc) ?>">
    <meta property="og:type"        content="website">
    <meta property="og:locale"      content="ar_AR">
</head>
<body>