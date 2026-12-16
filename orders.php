<?php
require_once __DIR__ . '/functions.php';
require_login();

$stmt = $pdo->prepare('SELECT id, total, created_at FROM orders WHERE user_id = ? ORDER BY id DESC');
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$orders = [];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>注文履歴 | ミニショップ</title>
</head>
<body>
    <?php require __DIR__ . '/nav.php'; ?>
    <h1>注文履歴</h1>
    <?php if (!$orders): ?>
        <p>まだ注文はありません。</p>
    <?php else: ?>
        <ul>
            <?php foreach ($orders as $order): ?>
                <li>
                    <a href="order_detail.php?id=<?= (int) $order['id'] ?>">注文番号 <?= (int) $order['id'] ?></a>
                    <?= h($order['created_at']) ?>　合計 <?= number_format($order['total']) ?>円
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
