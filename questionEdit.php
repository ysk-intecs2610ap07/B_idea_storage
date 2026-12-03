<?php
  include 'function.php';
  $dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
  $user = 'root';
  $password = 'pass';

  $questionId = isset($_GET['questionId']) ? (int)$_GET['questionId'] : null;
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
        <form action="questionEditWrite.php" method="post">
          <div class="form-group">
            <label>質問を編集する</label><br>
<textarea name="question"  classclass="form-control" rows="5">
<?php
if ($questionId){
  $test = getQuestionById($questionId);
  echo $test['question'];
}
?>
</textarea>
          </div>
          <div class="form-group">
          <input type="submit" class="btn btn-primary" value="更新">
          </div>
        </form>
          <input type="submit" class="btn btn-primary" value="戻る">
        <hr>
        <!-- 本文ここまで -->
    </main>
</body>
</html>