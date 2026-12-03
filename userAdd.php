<?php
/*
// 関数ファイルの呼び出し
include "関数のファイル";

// POSTで受け取った値を変数に格納
 $viewName = $_POST['viewName'];
 $userId = $_POST['userId'];
 $pass = $_POST['pass'];

//  名前が空欄もしくは本文が空欄の場合、userAdd.phpに移動する
 if($viewName == ''|| $userId == '' || $pass == ''){
    header("Location:userAdd.php");
    exit();
 }else{

try{
    // DBに接続しPDOインスタンスを作成
    $db = Connect();

    // プリペアドステートメントの設定
    // 実行するSQL文（↓以下の内容）を用意
    // $dbのprepare機能(メソッド)を実行し、$stmtに格納
    $stmt = $db->prepare("
    INSERT INTO users(name,loginId,password)
    VALUES(:name,:loginId,:password)");
    
    $stmt->bindParam(':name',$viewName,PDO::PARAM_STR);
    $stmt->bindParam(':loginId',$userId,PDO::PARAM_STR);
    $stmt->bindValue(':password',hash("sha256",$pass),PDO::PARAM_STR);

    // 実行するSQLの情報を格納したモノのexcute機能を使用して、SQLを実行
    // クエリの実行
    $stmt->execute();

    header('Location:login.php');
    exit();
 }catch(PDOException $e){
    exit('エラー：'.$e -> getMessage());
 }
 }
 */
?>


<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/common.css">
<title>利用者登録画面</title>
</head>
<body>
    <main>
        <form action="userAdd.php" method="post">
          <h1>アイデア倉庫</h1>
          <h2>新規登録画面</h2>
          <label class="sr-only">表示名</label>
          <input type="text" id="viewName" name="viewName" class="form-control" placeholder="表示名">
          <label class="sr-only">ユーザーID</label>
          <input type="text" id="userId" name="userId" class="form-control" placeholder="ユーザー名">
          <label class="sr-only">パスワード</label>
          <input type="password" id="pass" name="pass" class="form-control" placeholder="パスワード">
          <input type="submit" class="btn btn-primary btn-block" value="新規登録">
          <p><a href="index.php">ログイン画面へ</a></p>
        </form>
    </main>
</body>
</html>