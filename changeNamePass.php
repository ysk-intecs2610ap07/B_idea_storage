<?php
include "includes/function.php";
session_start();

$userId = $_SESSION['loginId'];
if (isset($_POST['pass'])) {
    $userPw = $_POST['pass'];
} else {
    $userPw = $_SESSION['pass'];
}

// ログインしてるIDと入力されたパスワードがDBになければ
// 前のページに戻りエラー文を表示
// DBにあればこのページを表示
if (!isUser($userId, $userPw) == true) {
    $_SESSION['err'] = 1;
    header('Location: confirmationPass.php');
    exit();
} else {
    $getUser = getUser($userId, $userPw);
    $nowName = $getUser['name'];
}
?>
<?php include('includes/header.php'); ?>
<div class="content">
    <h2>登録情報の変更</h2>
    <div class="form_comment">
        <div class="error">
            <?php
            //   エラー判定
            if(!isset($_SESSION['err'])) {
                echo "";
            } elseif ($_SESSION['err'] == 2) {
                echo "文字数エラーです";
                unset($_SESSION['err']);
                unset($_SESSION['pass']);
            }else {
            }
            ?>
        </div>
        <p>利用者IDの変更はできません。</p>
        <p>変更しない項目は空欄で送信してください。</p>
    </div>
    <div class="first_form">
        <form action="updateUser.php" method="post">
            <dl>
                <dt>現在の表示名</dt>
                <dd><?php echo $nowName ?></dd>
            </dl>
            <div>
                <label for="name">新しい表示名</label>
                <input type="text" id="name" name="name" placeholder="～10文字で記入">
            </div>
            <div>
                <label for="userPw">新しいパスワード</label>
                <input type="password" id="userPw" name="userPw" placeholder="6～10文字で記入">
                <input type="hidden" name="nowPw" value="<?= htmlspecialchars($userPw, ENT_QUOTES, 'UTF-8') ?>">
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
<?php include('includes/footer.php'); ?>