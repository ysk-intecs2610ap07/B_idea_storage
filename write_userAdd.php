<?php
session_start();  // セッション開始

// 関数ファイルの呼び出し
include "function.php";

// POSTで受け取った値を変数に格納
$viewName = $_POST['viewName'];
$userId = $_POST['userId'];
$pass = $_POST['pass'];

//  名前が空欄もしくは本文が空欄の場合、userAdd.phpに移動する
if ($viewName == '' || $userId == '' || $pass == '') {
    // 値１を$errNoにいれる
    $_SESSION['err'] = 1;
    header("Location:userAdd.php");
    exit();
} elseif (isUser($userId, $pass) == true) {
    $_SESSION['err'] = 2;
    header("Location:index.php");
    exit;
} elseif (!getUserId($userId) == false) {
    $_SESSION['err'] = 3;
    header("Location:userAdd.php");
    exit;
} elseif (addUser($viewName, $userId, $pass) == false) {
    $_SESSION['err'] = 5;
    header("Location:userAdd.php");
    exit;
} else {
    $_SESSION['err'] = 4;
}
header("Location:index.php");
