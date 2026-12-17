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
    <?php if (($_GET['error'] ?? '') === 'stock'): ?>
        <p>在庫が足りない商品があるため、注文できませんでした。個数を減らしてください。</p>
    <?php endif; ?>
    <?php if (!$rows): ?>
        <p>カートは空です。</p>
    <?php else: ?>
        <ul>
            <?php foreach ($rows as $row): ?>
                <li>
                    <?= h($row['product']['name']) ?>
                    <?= number_format($row['product']['price']) ?>円 × <?= (int) $row['quantity'] ?>個 ＝ <?= number_format($row['subtotal']) ?>円
                    <form action="cart_update.php" method="post">
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= (int) $row['product']['id'] ?>">
    <input type="number" name="quantity" value="<?= (int) $row['quantity'] ?>" min="1" max="99">
    <button type="submit">個数を変える</button>
</form>
<form action="cart_delete.php" method="post">
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= (int) $row['product']['id'] ?>">
    <button type="submit">削除</button>
</form>

                </li>
            <?php endforeach; ?>
        </ul>
        <p>合計：<?= number_format($total) ?>円</p>
                <?php if (isset($_SESSION['user_id'])): ?>
            <form action="order.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <button type="submit">注文を確定する</button>
            </form>
        <?php else: ?>
            <p>注文するには <a href="login.php">ログイン</a> してください。</p>
        <?php endif; ?>

    <?php endif; ?>
</body>
</html>
