<?php
require_once __DIR__ . '/functions.php';
check_post();

// セッションの中身をすべて消して、ログアウトする
$_SESSION = [];
session_regenerate_id(true);
header('Location: index.php');
exit;
