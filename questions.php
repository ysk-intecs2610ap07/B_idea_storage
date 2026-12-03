<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/common.css">
<title>質問一覧</title>
</head>
<body>
    <main>
        <p>ここは質問一覧の画面です</p>
<p><a href="logout.php">ログアウト</a></p>
        
        <?php
    // セッションの開始
    session_start();
    // もしセッションにidの値が入ってなかったら
    if(isset ($_SESSION['id'])){
        // login.phpのヘッダーに遷移する
        echo "セッションIDは".$_SESSION['id']."です";
        exit();
    }echo "セッションIDが入っていません";
?>
    </main>
</body>
</html>