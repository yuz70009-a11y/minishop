<?php
require_once __DIR__ . '/functions.php';

$cart = $_SESSION['cart'] ?? [];
$rows = [];
$total = 0;
foreach ($cart as $id => $quantity) {
    $stmt = $pdo->prepare('SELECT id, name, price FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    if (!$product) {
        continue;
    }
    $subtotal = $product['price'] * $quantity;
    $total += $subtotal;
    $rows[] = ['product' => $product, 'quantity' => $quantity, 'subtotal' => $subtotal];
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>カート | ミニショップ</title>
</head>
<body>
    <?php require __DIR__ . '/nav.php'; ?>
    <h1>カート</h1>
    <?php if (!$rows): ?>
        <p>カートは空です。</p>
    <?php else: ?>
        <ul>
            <?php foreach ($rows as $row): ?>
                <li>
                    <?= h($row['product']['name']) ?>
                    <?= number_format($row['product']['price']) ?>円 × <?= (int) $row['quantity'] ?>個 ＝ <?= number_format($row['subtotal']) ?>円
                </li>
            <?php endforeach; ?>
        </ul>
        <p>合計：<?= number_format($total) ?>円</p>
    <?php endif; ?>
</body>
</html>
