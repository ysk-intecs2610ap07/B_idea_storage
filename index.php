<?php
include "function.php";
session_start();

if (isset($_SESSION['loginId'])) {
  // セッションにユーザIDがある=ログインしている
  // ログイン済みならトップページに遷移する
  header('Location: questions.php');
  exit();

  // ログインしていないがユーザ名とパスワードが送信されたとき
} else if (isset($_POST['userId']) && isset($_POST['userPw'])) {
  // ユーザ情報がDBにあれば、セッションにユーザIDをセットしクッキーを取得
  if (isUser($_POST['userId'], $_POST['userPw']) == true) {
    $_SESSION['loginId'] = $_POST['userId'];
    setcookie('loginId', $_POST['userId'], time() + 60 * 60 * 24 * 30);

    // 値が入っていれば元のページに戻る
    if (isset($_SESSION['page'])) {
      header('Location:' . $_SESSION['page']);
      unset($_SESSION['page']);
      exit();

      // 値が入っていなければquestions.phpへ
    } else {
      header('Location: questions.php');
      exit;
    }
  } else {
    // ユーザ情報がDBになければ=ユーザ名・パスワードが間違っている可能性あり
    // もう一度ログインフォームを表示
    $_SESSION['err'] = 1;
    header('Location: index.php');
    exit();
  }
}
// ログインしていない場合は以降のログインフォームを表示する
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/reset.css">
  <link rel="stylesheet" href="css/common.css">
  <link rel="stylesheet" href="css/index_userAdd.css">
  <title>ログイン画面 | アイデア倉庫</title>
</head>

<body>
  <?php
  include "includes/header.php"; 
  ?>
  <main>
    <div class="content_wrap">
      <div class="content">
        <h2>ログイン画面</h2>

        <div class="error">
          <?php
          //   エラー判定
          if(isset($_SESSION['logout'])){
            echo $_SESSION['logout'];
            unset($_SESSION['logout']);
          }elseif (!isset($_SESSION['err'])) {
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
              <label for="userId">ユーザーID</label>
              <input type="text" id="userId" name="userId">
            </div>
            <div>
              <label for="userPw">パスワード</label>
              <input type="password" id="userPw" name="userPw">
            </div>
            <div>
              <input type="submit" value="ログイン" class="btn_01">
            </div>
          </form>
        </div>
        <div class="second_form">
          <form action="userAdd.php" method="$_GET">
            <input type="submit" value="新規登録画面へ" class="btn_01">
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