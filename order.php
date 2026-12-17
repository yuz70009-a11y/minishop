<?php
require_once __DIR__ . '/functions.php';
check_post();
require_login();

// カートの商品の価格をDBから読み直して、合計を計算する
$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;
foreach ($cart as $id => $quantity) {
    $stmt = $pdo->prepare('SELECT id, price FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    if ($product) {
        $items[] = ['id' => $product['id'], 'price' => $product['price'], 'quantity' => $quantity];
        $total += $product['price'] * $quantity;
    }
}
if (!$items) {
    header('Location: cart.php');
    exit;
}

// ここから commit までを「全部成功」か「全部取り消し」にする（トランザクション）
    $stock = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
    foreach ($items as $item) {
        $stock->execute([$item['quantity'], $item['id'], $item['quantity']]);
        if ($stock->rowCount() === 0) {
            $pdo->rollBack();
            header('Location: cart.php?error=stock');
            exit;
        }
    }
$pdo->beginTransaction();
try {
       $stmt = $pdo->prepare('INSERT INTO orders (user_id, total) VALUES (?, ?)');
    $stmt->execute([$_SESSION['user_id'], $total]);
    $orderId = (int) $pdo->lastInsertId();
       $stmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, price, quantity) VALUES (?, ?, ?, ?)');
    foreach ($items as $item) {
        $stmt->execute([$orderId, $item['id'], $item['price'], $item['quantity']]);
    }
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    exit('注文を保存できませんでした。もう一度お試しください。');
}

// 注文できたらカートを空にして、完了画面へ
$_SESSION['cart'] = [];
$_SESSION['last_order_id'] = $orderId;
header('Location: order_done.php');
exit;
