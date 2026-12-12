<?php include('includes/header.php'); ?>
<div class="content">
    <h2>登録情報の変更</h2>
    <div class="error">
        <?php
        session_start();
        //   エラー判定
        if (!isset($_SESSION['err'])) {
            echo "";
        } elseif ($_SESSION['err'] == 1) {
            echo "パスワードが間違っています";
            unset($_SESSION['err']);
        } else {
        }
        ?>
    </div>
    <div class="first_form">
        <div class="form_comment">
            <p>ログインを確認します。<br>もう一度パスワードを入力してください</p>
        </div>
        <form action="changeNamePass.php" method="post">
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
<?php include('includes/footer.php'); ?>