<?php


define('DB_HOST', 'localhost');
define('DB_PORT', '3308'); 
define('DB_NAME', 'ecommerce_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

if (!defined('BASE_URL')) {
    $docRoot  = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $siteRoot = realpath(__DIR__ . '/../');
    $docRoot  = str_replace('\\', '/', $docRoot ?: '');
    $siteRoot = str_replace('\\', '/', $siteRoot ?: '');
    $baseUrl  = '';
    if ($docRoot !== '' && $siteRoot !== '' && str_starts_with($siteRoot, $docRoot)) {
        $baseUrl = str_replace($docRoot, '', $siteRoot);
        $baseUrl = $baseUrl === '' ? '' : '/' . ltrim($baseUrl, '/');
    }
    if ($baseUrl === '') {
        $baseUrl = '/finalProjects/ecommerce';
    }
    define('BASE_URL', $baseUrl);
}

function getDBConnection(): PDO {
    static $pdo = null;
    
    if ($pdo === null) {
        
        $dsn = "mysql:host=" . DB_HOST . 
               ";port=" . DB_PORT . 
               ";dbname=" . DB_NAME . 
               ";charset=" . DB_CHARSET;
        
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            
            error_log("DB Connection Error: " . $e->getMessage());
            die(json_encode([
                'status' => 'error',
                'message' => 'خطأ في الاتصال بقاعدة البيانات'
            ]));
        }
    }
    
    return $pdo;
}