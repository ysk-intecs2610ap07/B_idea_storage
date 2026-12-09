<?php
include "function.php";
session_start();

if (!isUser($_SESSION['loginId'], $_POST['pass']) == true) {
    $_SESSION['err'] = 1;
    header('Location: confirmationPass.php');
    exit();
} else {
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/index_userAdd.css">
    <title>登録情報の変更 | アイデア倉庫</title>
</head>

<body>
    <?php
    include "includes/header.php";
    ?>
    <main>
        <div class="content_wrap">
            <div class="content">
                <h2>登録情報の変更</h2>
                <?php
                /*
        session_start();
        echo $_SESSION['loginId'];
        echo $_POST['pass'];
        */
                ?>
<p>利用者IDの変更はできません</p>
                <div class="error">
                    <?php
                    //   エラー判定
                    if (!isset($_SESSION['err'])) {
                        echo "";
                    } elseif ($_SESSION['err'] == 1) {
                        echo "IDもしくはパスワードが間違っています";
                        unset($_SESSION['err']);
                    } elseif ($_SESSION['err'] == 2) {
                        echo "登録済みです。ログインしてください";
                        unset($_SESSION['err']);
                    } elseif ($_SESSION['err'] == 4) {
                        echo "利用者登録に成功しました。ログインしてください";
                        unset($_SESSION['err']);
                    } else {
                    }
                    ?>
                </div>

                <div class="first_form">
                    <form action="index.php" method="post">
                        <div>
                            <label for="name">表示名</label>
                            <input type="text" id="name" name="name" >
                        </div>
                        <div>
                            <label for="userPw">パスワード</label>
                            <input type="password" id="userPw" name="userPw">
                        </div>
                        <div>
                            <input type="submit" value="変更" class="btn_01">
                        </div>
                    </form>
                </div>
                <div class="second_form">
                    <form action="questions.php" method="$_GET">
                        <input type="submit" value="トップページへ戻る" class="btn_01">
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