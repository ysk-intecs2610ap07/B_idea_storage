<?php
session_start();

// もしセッションにidの値が入ってなかったら（ログインしてなければ）
if (!isset($_SESSION['loginId'])) {
    // ログイン画面に遷移する
    $_SESSION['page'] = $_GET['page'];
    header('Location:index.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/common.css">
<title>Document</title>
</head>
<body>
    <main>
        <p>ここは質問入力(questionInput.php)の画面です</p>
        <p><a href="logout.php">ログアウト</a></p>

        <?php
        // セッションにidの値が入ってたら、セッションidを表示する
        if (isset($_SESSION['id'])) {
            echo"状態：ログイン済みです<br>";
            echo "セッションIDは" . $_SESSION['id'] . "です";
        }else{
            echo"状態：未ログインです";
        }
        ?>
        <br>
</body>
</html>