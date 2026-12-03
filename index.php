<?php
// 関数ファイルの呼び出し
include "function.php";

session_start();  // セッション開始

if (isset($_SESSION['id'])) {
  // セッションにユーザIDがある=ログインしている
  // ログイン済みならトップページに遷移する
  header('Location: questions.php');
  exit();
} else if (isset($_POST['userId']) && isset($_POST['userPw'])) {
  // ログインしていないがユーザ名とパスワードが送信されたとき
  // ユーザ情報がDBにあれば
  if (isUser($_POST['userId'], $_POST['userPw']) == true) {
    // ユーザが存在していたら、セッションにユーザIDをセット
    $_SESSION['id'] = $_POST['userId'];
    header('Location: questions.php');
    exit();

  } else {
    // ユーザ情報がDBになければ
    // ユーザ名・パスワードが間違っている可能性あり
    // もう一度ログインフォームを表示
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
  <title>ログイン画面</title>
</head>

<body>
  <main>
    <form action="index.php" method="post">
      <h1>アイデア倉庫</h1>
      <h2>ログイン画面</h2>
      <label class="sr-only">利用者ID</label>
      <input type="text" id="userId" name="userId" class="form-control" placeholder="利用者ID">
      <label class="sr-only">パスワード</label>
      <input type="password" id="userPw" name="userPw" class="form-control" placeholder="パスワード">
      <input type="submit" class="btn btn-primary btn-block" value="ログイン">
      <p><a href="userAdd.php">新規登録の画面へ</a></p><br>

    </form>
  </main>
</body>

</html>