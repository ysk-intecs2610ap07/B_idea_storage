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
  <link rel="stylesheet" href="css/common.css">
  <link rel="stylesheet" href="css/index.css">
  <title>ログイン</title>
</head>

<body>
  <main>
    <p><a href="mokuzi.php">目次</a></p>
    <p><a href="questions.php">アイデア倉庫</a></p>

    <form action="index.php" method="post">
      <h2>ログイン画面</h2>

      <?php
      //   エラー判定
      if (!isset($_SESSION['err'])) {
        echo "";
      } elseif ($_SESSION['err'] == 1) {
        echo '<div style="color: #f90f0f;">IDもしくはパスワードが間違っています</div>';
        unset($_SESSION['err']);
      } elseif ($_SESSION['err'] == 2) {
        echo '<div style="color: #f90f0f;">登録済みです。ログインしてください</div>';
        unset($_SESSION['err']);
      } elseif ($_SESSION['err'] == 4) {
        echo '<div style="color: #0f94f9;">利用者登録に成功しました。ログインしてください</div>';
        unset($_SESSION['err']);
      } else {
      }
      ?><br>
      <div class="inputs">
        <div class="input">
          <label>利用者ID</label>
          <input type="text" id="userId" name="userId">
        </div>
        <div class="input">
          <label>パスワード</label>
          <input type="password" id="userPw" name="userPw">
        </div>
      </div>
      <br>
      <input type="submit" class="btn" value="ログイン">
    </form>

    <form action="userAdd.php" method="get">
      <input type="submit" class="btn" value="新規登録画面へ">
    </form>
  </main>
</body>

</html>