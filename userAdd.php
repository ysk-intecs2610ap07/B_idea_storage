<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/index_userAdd.css">
    <title>利用者登録 | アイデア倉庫</title>
</head>

<body>
    <?php
    include "includes/header.php";
    ?>
    <main>
        <div class="content_wrap">
            <div class="content">
                <h2>利用者登録</h2>
                <div class="error">
                    <?php
                    //   セッション開始
                    session_start();
                    //   エラー文の表示判定
                    if (!isset($_SESSION['err'])) {
                        echo "";
                    } elseif ($_SESSION['err'] == 1) {
                        echo "空欄の項目があります";
                        unset($_SESSION['err']);
                    } elseif ($_SESSION['err'] == 3) {
                        echo "そのIDは既に使われているため、使用できません";
                        unset($_SESSION['err']);
                    }elseif ($_SESSION['err'] == 5) {
                        echo "10文字以上の項目があります。文字数を収めてください";
                        unset($_SESSION['err']);
                    } else {
                    }
                    ?>
                </div>
                <div class="first_form">
                    <p>すべての項目を10文字以内で登録してください</p><br>
                    <form action="write_userAdd.php" method="post">

                        <div>
                            <label for="viewName">表示名</label>
                            <input type="text" id="viewName" name="viewName">
                        </div>
                        <div>
                            <label for="userId">ユーザーID</label>
                            <input type="text" id="userId" name="userId">
                        </div>
                        <div>
                            <label for="pass">パスワード</label>
                            <input type="password" id="pass" name="pass">
                        </div>
                        <div>
                            <input type="submit" class="btn_01" value="新規登録">
                        </div>
                    </form>
                </div>
                <div class="second_form">
                    <form action="index.php" method="get">
                        <input type="submit" class="btn_01" value="ログイン画面へ戻る">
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