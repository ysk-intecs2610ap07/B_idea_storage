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
            <?php
            session_start();  // セッション開始
            //   もし＄_SESSIONが１なら
            if (!isset($_SESSION['err'])) {
                echo "";
            } elseif ($_SESSION['err'] == 1) {
                echo '<div style="color: #f90f0f;">エラー！空欄の項目があります</div>';
                unset($_SESSION['err']);
            }else{
            }
            ?>
            <br>
            <label class="sr-only">表示名</label>
            <input type="text" id="viewName" name="viewName" class="form-control" placeholder="表示名"><br>
            <label class="sr-only">ユーザーID</label>
            <input type="text" id="userId" name="userId" class="form-control" placeholder="ユーザー名"><br>
            <label class="sr-only">パスワード</label>
            <input type="password" id="pass" name="pass" class="form-control" placeholder="パスワード"><br>
            <input type="submit" class="btn btn-primary btn-block" value="新規登録">
            <p><a href="index.php">ログイン画面へ</a></p><br>
        </form>
    </main>
</body>

</html>