<?php
// セッションの開始
session_start();
// もしセッションにidの値が入ってたら
if (isset($_SESSION['loginId'])) {
    // セッションのidの値を削除する
    unset($_SESSION['loginId']);
}
// ログイン画面に遷移
$_SESSION['logout'] = "ログアウトしました";
header('Location:index.php');
exit;
