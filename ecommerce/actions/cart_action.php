<?php


session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$action    = $_POST['action']     ?? $_GET['action'] ?? '';
$productId = (int)($_POST['product_id'] ?? 0);
$quantity  = (int)($_POST['quantity']   ?? 1);


$validActions = ['add', 'update', 'remove', 'clear'];
if (!in_array($action, $validActions)) {
    respondWithError('إجراء غير صحيح');
}

try {
    $pdo = getDBConnection();
    
    switch ($action) {
        case 'add':
            handleAddToCart($pdo, $productId, $quantity);
            break;
            
        case 'update':
            handleUpdateCart($pdo, $productId, $quantity);
            break;
            
        case 'remove':
            handleRemoveFromCart($pdo, $productId);
            break;
            
        case 'clear':
            handleClearCart($pdo);
            break;
    }
    
} catch (PDOException $e) {
    error_log("Cart Error: " . $e->getMessage());
    respondWithError('حدث خطأ في العملية');
}



function handleAddToCart(PDO $pdo, int $productId, int $quantity): void {
    
    if ($productId <= 0 || $quantity <= 0) {
        respondWithError('بيانات غير صحيحة');
    }
    
    
    $stmt = $pdo->prepare(
        "SELECT product_id, stock_quantity, name, price 
         FROM products 
         WHERE product_id = ? 
         LIMIT 1"
    );
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    
    if (!$product) {
        respondWithError('المنتج غير موجود');
    }
    
    if ($product['stock_quantity'] < $quantity) {
        respondWithError('الكمية المطلوبة غير متاحة في المخزون');
    }
    
    if (isLoggedIn()) {
        
        $userId = getCurrentUserId();
        
        $stmt = $pdo->prepare(
            "INSERT INTO cart_items (user_id, product_id, quantity) 
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE 
             quantity = LEAST(quantity + VALUES(quantity), ?)"
        );
        $stmt->execute([$userId, $productId, $quantity, $product['stock_quantity']]);
        
    } else {
        
        $_SESSION['guest_cart'][$productId] = 
            min(
                ($_SESSION['guest_cart'][$productId] ?? 0) + $quantity,
                $product['stock_quantity']
            );
    }
    
    respondWithSuccess('تمت الإضافة إلى السلة ✓', [
        'cart_count' => getCartCount($pdo),
        'product'    => $product['name'],
    ]);
}

function handleUpdateCart(PDO $pdo, int $productId, int $quantity): void {
    if ($quantity <= 0) {
        handleRemoveFromCart($pdo, $productId);
        return;
    }
    
    if (!isLoggedIn()) {
        $_SESSION['guest_cart'][$productId] = $quantity;
        respondWithSuccess('تم التحديث');
    }
    
    $stmt = $pdo->prepare(
        "UPDATE cart_items 
         SET quantity = ? 
         WHERE user_id = ? AND product_id = ?"
    );
    $stmt->execute([$quantity, getCurrentUserId(), $productId]);
    
    respondWithSuccess('تم تحديث الكمية', [
        'cart_count' => getCartCount($pdo)
    ]);
}

function handleRemoveFromCart(PDO $pdo, int $productId): void {
    if (!isLoggedIn()) {
        unset($_SESSION['guest_cart'][$productId]);
        respondWithSuccess('تم الحذف من السلة');
    }
    
    $stmt = $pdo->prepare(
        "DELETE FROM cart_items 
         WHERE user_id = ? AND product_id = ?"
    );
    $stmt->execute([getCurrentUserId(), $productId]);
    
    respondWithSuccess('تم الحذف من السلة', [
        'cart_count' => getCartCount($pdo)
    ]);
}

function handleClearCart(PDO $pdo): void {
    requireLogin();
    
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
    $stmt->execute([getCurrentUserId()]);
    
    respondWithSuccess('تم تفريغ السلة');
}

function getCartCount(PDO $pdo): int {
    if (!isLoggedIn()) {
        return array_sum($_SESSION['guest_cart'] ?? []);
    }
    
    $stmt = $pdo->prepare(
        "SELECT COALESCE(SUM(quantity), 0) 
         FROM cart_items 
         WHERE user_id = ?"
    );
    $stmt->execute([getCurrentUserId()]);
    return (int)$stmt->fetchColumn();
}



function respondWithSuccess(string $message, array $data = []): void {
    if (isAjaxRequest()) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'status'  => 'success',
            'message' => $message,
            'data'    => $data,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    $_SESSION['success'] = $message;
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/index.php'));
    exit;
}

function respondWithError(string $message): void {
    if (isAjaxRequest()) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(400);
        echo json_encode([
            'status'  => 'error',
            'message' => $message,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    $_SESSION['error'] = $message;
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/index.php'));
    exit;
}

function isAjaxRequest(): bool {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}