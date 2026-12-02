<?php
  /*
  
  
  session_start();  // セッション開始

  if (isset($_SESSION['id'])){
    // セッションにユーザIDがある=ログインしている
    // ログイン済みなら質問一覧ページに遷移する
    header('Location: question.php');
    exit();

  } else if (isset($_POST['name']) && isset($_POST['password'])){

    // ログインしていないがユーザ名とパスワードが送信されたとき
    // DBに接続
    $dsn = 'mysql:host=localhost;dbname=tennis;charset=utf8'; 
    $user = 'tennisuser';
    $password = 'password';

    try {
      $db = new PDO($dsn, $user, $password);
      $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
      // プリペアドステートメントを作成
      $stmt = $db->prepare("SELECT * FROM users WHERE name=:name AND password=:pass");

      // パラメータ割り当て
      $stmt->bindParam(':name', $_POST['name'], PDO::PARAM_STR);
      $stmt->bindValue(':pass', hash("sha256", $_POST['password']), PDO::PARAM_STR);
      // クエリ実行
      $stmt->execute();

      if ($row = $stmt->fetch()){
        // ユーザが存在していたら、セッションにユーザIDをセット
        $_SESSION['id'] = $row['id'];
        header('Location: index.php');
        exit();
      } else {
        // 1レコードも取得できなかったとき
        // ユーザ名・パスワードが間違っている可能性あり
        // もう一度ログインフォームを表示
        header('Location: login.php');
        exit();
      }
    } catch (PDOException $e){
      exit('エラー：' . $e->getMessage());
    }
  }
  // ログインしていない場合は以降のログインフォームを表示する


*/
  ?>



<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/common.css">
<title>Document</title>
</head>
<body>
    <main>
        <form action="index.php" method="post">
          <h1>アイデア倉庫</h1>
          <h2>ログイン画面</h2>
          <label class="sr-only">ユーザ名</label>
          <input type="text" id="name" name="name" class="form-control" placeholder="ユーザ名">
          <label class="sr-only">パスワード</label>
          <input type="password" id="password" name="password" class="form-control" placeholder="パスワード">
          <input type="submit" class="btn btn-primary btn-block" value="ログイン">
          <p><a href="userAdd.php">新規登録の画面へ</a></p>
        </form>
    </main>
</body>
</html>