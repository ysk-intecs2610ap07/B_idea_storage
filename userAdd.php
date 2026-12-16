<?php include('includes/header.php'); ?>
<div class="content">
    <h2>利用者登録</h2>
    <div class="error">
        <?php
        //   セッション開始
        session_start();
        //   エラー文の表示判定
        var_dump($_SESSION['err']);

        if (!isset($_SESSION['err'])) {
            echo "";
        } elseif ($_SESSION['err'] == 1) {
            echo "空欄の項目があります";
            unset($_SESSION['err']);
        } elseif ($_SESSION['err'] == 3) {
            echo "そのIDは既に使われているため、使用できません";
            unset($_SESSION['err']);
        }elseif ($_SESSION['err'] == 5) {
            echo "文字数エラーです";
            unset($_SESSION['err']);
        } else {
        }
        ?>
    </div>
    <div class="first_form">
        <form action="write_userAdd.php" method="post">

            <div>
                <label for="viewName">表示名</label>
                <input type="text" id="viewName" name="viewName" placeholder="～10文字で記入">
            </div>
            <div>
                <label for="userId">ユーザーID</label>
                <input type="text" id="userId" name="userId" placeholder="8～10文字で記入">
            </div>
            <div>
                <label for="pass">パスワード</label>
                <input type="password" id="pass" name="pass" placeholder="6～10文字で記入">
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
<?php include('includes/footer.php'); ?>