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
        <p>ここは質問詳細(detail.php)の画面です</p>
        <p><a href="logout.php">ログアウト</a></p>

        <?php
        // セッションの開始
        session_start();
        // セッションにidの値が入ってたら、セッションidを表示する
        if (isset($_SESSION['loginId'])) {
            echo "状態：ログイン済みです<br>";
            echo "セッションIDは" . $_SESSION['loginId'] . "です";
        } else {
            echo "状態：未ログインです";
        }
        ?>

    </main>
</body>
</html>