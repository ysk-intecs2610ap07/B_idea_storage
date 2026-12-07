<?php
// 関数ファイルの呼び出し
include "function.php";
session_start();  // セッション開始

if (isset($_SESSION['loginId'])) {
  // セッションにユーザIDがある=ログインしている
  // ログイン済みならトップページに遷移する
  header('Location: mokuzi.php');
  // header('Location: questions.php');
  exit();

  // ログインしていないがユーザ名とパスワードが送信されたとき
} else if (isset($_POST['userId']) && isset($_POST['userPw'])) {
  // ユーザ情報がDBにあれば、セッションにユーザIDをセット
  if (isUser($_POST['userId'], $_POST['userPw']) == true) {
    $_SESSION['loginId'] = $_POST['userId'];
    setcookie('loginId', $_POST['userId'], time() + 60 * 60 * 24 * 30);

    // 値が入っていれば元のページに戻る
    if (isset($_SESSION['page'])) {
      header('Location:' . $_SESSION['page']);
      unset($_SESSION['page']);
      exit();

      // ↓本番では消えます！値が入っていなければmokuzi.phpへ↓
    } else {
      header('Location: mokuzi.php');

      // ↓本当はこれ！値が入っていなければquestion.phpへ↓
      // header('Location: questions.php');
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
  <title>ログイン</title>
</head>

<body>
  <main>
    <p><a href="mokuzi.php">目次</a></p><br>
    <p><a href="questions.php">アイデア倉庫</a></p><br>
    <form action="index.php" method="post">
      <h2>ログイン画面</h2>
      <?php
      //   エラー表示
      if (!isset($_SESSION['err'])) {
        echo "";
      } elseif ($_SESSION['err'] == 1) {
        echo '<div style="color: #f90f0f;">IDもしくはパスワードが間違っています</div>';
        unset($_SESSION['err']);
      } elseif ($_SESSION['err'] == 2) {
        echo '<div style="color: #f90f0f;">すでに登録されてるIDとパスワードです。ログインしてください</div>';
        unset($_SESSION['err']);
      } elseif ($_SESSION['err'] == 3) {
        echo '<div style="color: #0f94f9;">利用者登録に成功しました。ログインしてください</div>';
        unset($_SESSION['err']);
      } else {
      }
      ?><br>
      <label class="sr-only">利用者ID</label>
      <input type="text" id="userId" name="userId" class="form-control" placeholder="利用者ID"><br>
      <label class="sr-only">パスワード</label>
      <input type="password" id="userPw" name="userPw" class="form-control" placeholder="パスワード"><br>
      <input type="submit" class="btn btn-primary btn-block" value="ログイン">
      <p><a href="userAdd.php">新規登録の画面へ</a></p><br>

    </form>
  </main>
</body>

</html>