<?php
require_once __DIR__ . '/functions.php';

$errors = [];
$name = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_post();
    $name = trim((string) filter_input(INPUT_POST, 'name'));
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $password = (string) filter_input(INPUT_POST, 'password');

        if ($name === '' || mb_strlen($name) > 50) {
        $errors[] = '名前は1〜50文字で入力してください。';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'メールアドレスの形式が正しくありません。';
    }
    if (strlen($password) < 8) {
        $errors[] = 'パスワードは8文字以上にしてください。';
    }


        if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'このメールアドレスは登録済みです。';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: register.php?done=1');
            exit;
        }
    }

}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>会員登録 | ミニショップ</title>
</head>
<body>
    <?php require __DIR__ . '/nav.php'; ?>
    <h1>会員登録</h1>
    <?php if (isset($_GET['done'])): ?>
        <p>登録しました。</p>
    <?php endif; ?>
    <?php foreach ($errors as $error): ?>
        <p><?= h($error) ?></p>
    <?php endforeach; ?>
    <form action="register.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <p><label>名前 <input type="text" name="name" value="<?= h($name) ?>"></label></p>
        <p><label>メールアドレス <input type="email" name="email" value="<?= h($email) ?>"></label></p>
        <p><label>パスワード（8文字以上） <input type="password" name="password"></label></p>
        <button type="submit">登録する</button>
    </form>
</body>
</html>
