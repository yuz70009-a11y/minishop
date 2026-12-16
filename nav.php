<p>
    ミニショップ
    | <a href="index.php">商品一覧</a>
    | <a href="cart.php">カート（<?= cart_count() ?>個）</a>
    |     <?php if (isset($_SESSION['user_id'])): ?>
        | <?= h($_SESSION['user_name']) ?>さん
                | <a href="orders.php">注文履歴</a>
    <?php else: ?>
        | <a href="login.php">ログイン</a>
        | <a href="register.php">会員登録</a>
    <?php endif; ?>

</p>
<?php if (isset($_SESSION['user_id'])): ?>
    <form action="logout.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <button type="submit">ログアウト</button>
    </form>
<?php endif; ?>

<hr>