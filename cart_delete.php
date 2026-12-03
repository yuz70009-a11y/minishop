<?php
require_once __DIR__ . '/functions.php';
check_post();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(400);
    exit('商品が正しくありません。');
}

unset($_SESSION['cart'][$id]);


header('Location: cart.php');
exit;
