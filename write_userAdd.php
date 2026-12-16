<?php
session_start();  // セッション開始

// 関数ファイルの呼び出し
include "includes/function.php";

// POSTで受け取った値を変数に格納
$viewName = $_POST['viewName'];
$userId = $_POST['userId'];
$pass = $_POST['pass'];

//  エラー分岐
if (isBlank($viewName)  || isBlank($userId) || isBlank($pass))
    {
    // １：空欄の場合userAddに戻る
    // ２：すでに登録されているIDとパスワードだったらindexへ
    // ３：IDに重複があったら登録できずuserAddに戻る
    // ４：登録完了
    // ５：表示名、ID、パスワードが１０文字以上だとuserAddに戻る
    // 　：IDが８文字以下、パスワードが６文字以下でもuserAddに戻る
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
header("Location:index.php");
exit();
}
