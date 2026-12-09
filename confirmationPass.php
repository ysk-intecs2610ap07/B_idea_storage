<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/index_userAdd.css">
    <title>パスワード確認 | アイデア倉庫</title>
</head>

<body>
    <?php
    include "includes/header.php";
    ?>
    <main>
        <div class="content_wrap">
            <div class="content">
                <h2>登録情報の変更</h2>
                <div class="error">
                    <?php
                    //   セッション開始
                    session_start();
                    //   エラー文の表示判定
                    if (!isset($_SESSION['err'])) {
                        echo "";
                    } elseif ($_SESSION['err'] == 1) {
                        echo '<div style="color: #f90f0f;">パスワードが間違っています</div>';
                        unset($_SESSION['err']);
                    }else {
                    }
                    ?>
                </div>
                <div class="first_form">
                    <form action="changeNamePass.php" method="post">

                        <div>
                            <p>ログインを確認します。もう一度パスワードを入力してください</p>
                        </div>
                        
                        <div>
                            <label for="pass">パスワード</label>
                            <input type="password" id="pass" name="pass">
                        </div>
                        <div>
                            <input type="submit" class="btn_01" value="送信">
                        </div>
                    </form>
                </div>
                <div class="second_form">
                    <form action="questions.php" method="get">
                        <input type="submit" class="btn_01" value="トップ画面へ戻る">
                    </form>
                </div>
            </div>
        </div>
    </main>
    <?php
    include "includes/footer.php";
    ?>
</body>

</html>