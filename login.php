<?php
require_once __DIR__ . '/functions.php';

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_post();
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $password = (string) filter_input(INPUT_POST, 'password');

        $stmt = $pdo->prepare('SELECT id, name, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    $ok = $user && password_verify($password, $user['password_hash']);

    $ok = false;
    if ($ok) {
               session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        exit;
    }
    $error = 'メールアドレスまたはパスワードが違います。';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ログイン | ミニショップ</title>
</head>
<body>
    <?php require __DIR__ . '/nav.php'; ?>
    <h1>ログイン</h1>
    <?php if ($error !== ''): ?>
        <p><?= h($error) ?></p>
    <?php endif; ?>
    <form action="login.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <p><label>メールアドレス <input type="email" name="email" value="<?= h($email) ?>"></label></p>
        <p><label>パスワード <input type="password" name="password"></label></p>
        <button type="submit">ログインする</button>
    </form>
    <p>はじめての人は <a href="register.php">会員登録</a></p>
</body>
</html>
