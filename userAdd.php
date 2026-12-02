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
        <form action="login.php" method="post">
          <h1>アイデア倉庫</h1>
          <h2>新規登録画面</h2>
          <label class="sr-only">ユーザ名</label>
          <input type="text" id="name" name="name" class="form-control" placeholder="ユーザ名">
          <label class="sr-only">パスワード</label>
          <input type="password" id="password" name="password" class="form-control" placeholder="パスワード">
          <input type="submit" class="btn btn-primary btn-block" value="新規登録">
          <p><a href="index.php">ログイン画面へ</a></p>
        </form>
    </main>
</body>
</html>