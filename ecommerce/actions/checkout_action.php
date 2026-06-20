<?php


session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin(BASE_URL . '/customer/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/customer/cart.php');
    exit;
}

$userId          = getCurrentUserId();
$shippingAddress = trim($_POST['shipping_address'] ?? '');

if (empty($shippingAddress)) {
    $_SESSION['error'] = 'يرجى إدخال عنوان الشحن';
    header('Location: ' . BASE_URL . '/customer/cart.php');
    exit;
}

try {
    $pdo = getDBConnection();
    
    
    $stmt = $pdo->prepare(
        "SELECT ci.product_id, ci.quantity, p.price, p.name, p.stock_quantity
         FROM cart_items ci
         JOIN products p ON p.product_id = ci.product_id
         WHERE ci.user_id = ?
         FOR UPDATE"
    );
    $stmt->execute([$userId]);
    $cartItems = $stmt->fetchAll();
    
    if (empty($cartItems)) {
        $_SESSION['error'] = 'سلة التسوق فارغة';
        header('Location: ' . BASE_URL . '/customer/cart.php');
        exit;
    }
    
    
    foreach ($cartItems as $item) {
        if ($item['stock_quantity'] < $item['quantity']) {
            $_SESSION['error'] = "المنتج \"{$item['name']}\" غير متوفر بالكمية المطلوبة";
            header('Location: ' . BASE_URL . '/customer/cart.php');
            exit;
        }
    }
    
    
    $totalAmount = array_reduce($cartItems, function($carry, $item) {
        return $carry + ($item['price'] * $item['quantity']);
    }, 0.0);
    
    
    $pdo->beginTransaction();
    
    
    $stmt = $pdo->prepare(
        "INSERT INTO orders (user_id, total_amount, shipping_address, status) 
         VALUES (?, ?, ?, 'pending')"
    );
    $stmt->execute([$userId, $totalAmount, $shippingAddress]);
    $orderId = $pdo->lastInsertId();
    
    
    $stmt = $pdo->prepare(
        "INSERT INTO order_items (order_id, product_id, quantity, unit_price) 
         VALUES (?, ?, ?, ?)"
    );
    
    $updateStock = $pdo->prepare(
        "UPDATE products 
         SET stock_quantity = stock_quantity - ? 
         WHERE product_id = ?"
    );
    
    foreach ($cartItems as $item) {
        $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
        $updateStock->execute([$item['quantity'], $item['product_id']]);
    }
    
    
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
    $stmt->execute([$userId]);
    
    
    $pdo->commit();
    
    $_SESSION['success'] = 'تم تقديم طلبك بنجاح! رقم الطلب: #' . $orderId;
    header('Location: ' . BASE_URL . "/customer/order_confirmation.php?id=$orderId");
    exit;
    
} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Checkout Error: " . $e->getMessage());
    $_SESSION['error'] = 'حدث خطأ أثناء معالجة الطلب، يرجى المحاولة لاحقاً';
    header('Location: ' . BASE_URL . '/customer/cart.php');
    exit;
}