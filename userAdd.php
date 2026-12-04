
userAdd.php
100%
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/common.css">
    <title>利用者登録画面</title>
</head>

<body>
    <main>
        <form action="write_userAdd.php" method="post">
            <h1>アイデア倉庫</h1>
            <h2>利用者登録</h2>
            <label class="sr-only">表示名</label>
            <input type="text" id="viewName" name="viewName" class="form-control" placeholder="表示名">
            <label class="sr-only">ユーザーID</label>
            <input type="text" id="userId" name="userId" class="form-control" placeholder="ユーザー名">
            <label class="sr-only">パスワード</label>
            <input type="password" id="pass" name="pass" class="form-control" placeholder="パスワード">
            <input type="submit" class="btn btn-primary btn-block" value="新規登録">
            <p><a href="index.php">ログイン画面へ</a></p><br>

            <?php
            session_start();  // セッション開始
            //   もし＄_SESSIONが１なら
            if (!isset($_SESSION['err'])) {
                echo "";
            } elseif ($_SESSION['err'] == 1) {
                echo "エラー！空欄の項目があります";
                unset($_SESSION['err']);
            } elseif($_SESSION['err'] == 2) {
                echo"登録情報がすでにあります。ログインしてください";
                unset($_SESSION['err']);
            }else{
            }
            ?>
        </form>
    </main>
</body>

</html>
userAdd.php を表示しています。