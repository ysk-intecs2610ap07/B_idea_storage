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
        <h1>ここは目次(mokuzi.php)の画面です</h1>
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
        <br><br>


        <h2>ログインしないと見れないページ</h2>
        <form action="questionInput.php" method="get">
            <input type="hidden" name="page" value="questionInput.php">
            <input type="submit" class="btn btn-primary btn-block" value="質問入力（questionInput.php）">
        </form>
        <form action="answer.php" method="get">
            <input type="hidden" name="page" value="questionInput.php">
            <input type="submit" class="btn btn-primary btn-block" value="回答入力（answer.php）">
        </form>

        <h2>ログインしなくても見れるページ</h2>
        <form action="questions.php" method="get">
            <input type="submit" class="btn btn-primary btn-block" value="質問一覧（questions.php）"><br>
        </form>
        <form action="detail.php" method="get">
            <input type="submit" class="btn btn-primary btn-block" value="質問詳細（detail.php）"><br>
        </form>
        <form action="questionEdit.php" method="get">
            <input type="submit" class="btn btn-primary btn-block" value="質問編集（questionEdit.php）"><br>
        </form>
    </main>
</body>
</html>