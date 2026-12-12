<?php
session_start();  // セッション開始

// 関数ファイルの呼び出し
include "includes/function.php";

// POSTで受け取った値を変数に格納
$nowPw = $_POST['nowPw']?? null;
$userId = $_SESSION['loginId'];

$getUser = getUser($userId, $nowPw);
$nowName = $getUser['name'];
$id = $getUser['id'];

if ($_POST['userPw'] == '') {
    $userPw = $nowPw;
} else {
    $userPw = $_POST['userPw'];
}
if ($_POST['name'] == '') {
    $viewName = $nowName;
} else {
    $viewName = $_POST['name'];
}
try {
    // DBに接続
    $db = Connect();
    // プリペアドステートメントを作成
    $stmt = $db->prepare("UPDATE user SET loginId = :loginId, password = :password, name = :name WHERE id = :id");
    // パラメータを割り当て
    $stmt->bindParam(':loginId', $userId, PDO::PARAM_STR);
    $stmt->bindParam(':password', $userPw, PDO::PARAM_STR);
    $stmt->bindParam(':name', $viewName, PDO::PARAM_STR);
    $stmt->bindParam(':id', $id, PDO::PARAM_STR);
    // クエリの実行
    $stmt->execute();
    header('Location:changeFinish.php');
    exit();
} catch (PDOException $e) {
    $_SESSION['pass'] = $nowPw;
    $_SESSION['err'] = 2;
    header('Location:changeNamePass.php');
    exit();
}
?>
