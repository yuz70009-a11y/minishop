<?php
require_once __DIR__ . '/functions.php';
require_login();

$orderId = (int) ($_SESSION['last_order_id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>注文完了 | ミニショップ</title>
</head>
<body>
    <?php require __DIR__ . '/nav.php'; ?>
    <h1>ご注文ありがとうございました</h1>
    <?php if ($orderId > 0): ?>
        <p>注文番号：<?= (int) $orderId ?></p>
        <p><a href="order_detail.php?id=<?= (int) $orderId ?>">注文の内容を見る</a></p>
    <?php endif; ?>
    <p><a href="index.php">商品一覧へ戻る</a></p>
</body>
</html>
 