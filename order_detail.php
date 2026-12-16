<?php
require_once __DIR__ . '/functions.php';
require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$stmt = $pdo->prepare('SELECT id, total, created_at FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    exit('注文が見つかりません。');
}

// 注文の明細を、商品名と一緒に取り出す（JOIN）
$stmt = $pdo->prepare(
    'SELECT products.name, order_items.price, order_items.quantity
    FROM order_items
    JOIN products ON products.id = order_items.product_id
    WHERE order_items.order_id = ?'
);
$stmt->execute([$order['id']]);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>注文の内容 | ミニショップ</title>
</head>
<body>
    <?php require __DIR__ . '/nav.php'; ?>
    <h1>注文番号 <?= (int) $order['id'] ?></h1>
    <p>注文日時：<?= h($order['created_at']) ?></p>
    <ul>
        <?php foreach ($items as $item): ?>
            <li><?= h($item['name']) ?>（<?= number_format($item['price']) ?>円 × <?= (int) $item['quantity'] ?>個）</li>
        <?php endforeach; ?>
    </ul>
    <p>合計：<?= number_format($order['total']) ?>円</p>
    <p><a href="orders.php">注文履歴へ戻る</a></p>
</body>
</html>
