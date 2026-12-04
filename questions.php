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
        <p>ここは質問一覧(questions.php)の画面です</p>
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


        <form action="questionInput.php" method="get">
            <input type="hidden" name="page" value="questionInput.php">
            <input type="submit" class="btn btn-primary btn-block" value="質問入力する(ログインしないと見れません）">
        </form>

        <form action="detail.php" method="get">
            <input type="submit" class="btn btn-primary btn-block" value="詳細を見る(ログインしなくても見れます）"><br>

        </form>






        <!-- <p><a href="detail.php">質問詳細画面(detail.php)</a>未ログインでも見れます</p><br> -->
        <!-- <p><a href="questionInput.php">質問入力画面(questionInput.php)</a>ログインしないと見れません</p><br> -->


    </main>
</body>

</html>