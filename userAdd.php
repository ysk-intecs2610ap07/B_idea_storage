<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/index.css">
    <title>利用者登録画面</title>
</head>

<body>
    <main>
        <p><a href="questions.php">アイデア倉庫</a></p>
        <form action="write_userAdd.php" method="post">
            <h2>利用者登録</h2>
            <?php
            //   セッション開始
            session_start();
            //   エラー文の表示判定
            if (!isset($_SESSION['err'])) {
                echo "";
            } elseif ($_SESSION['err'] == 1) {
                echo '<div style="color: #f90f0f;">エラー！空欄の項目があります</div>';
                unset($_SESSION['err']);
            } 
             elseif ($_SESSION['err'] == 3) {
                echo '<div style="color: #f90f0f;">エラー！そのIDは既に使われています</div>';
                unset($_SESSION['err']);
            } else {
            }
            ?>
            <br>
            <div class="inputs">
                <div class="input">
                    <label>表示名</label>
                    <input type="text" id="viewName" name="viewName">
                </div>
                <div class="input">
                    <label>ユーザーID</label>
                    <input type="text" id="userId" name="userId">
                </div>
                <div class="input">
                    <label class="sr-only">パスワード</label>
                    <input type="password" id="pass" name="pass">
                </div>
            </div>
            <br>
            <input type="submit" class="btn" value="新規登録">
        </form>

        <form action="index.php" method="get">
            <input type="submit" class="btn" value="ログイン画面へ戻る">
        </form>
    </main>
</body>

</html>