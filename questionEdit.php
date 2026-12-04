<?php
  include 'function.php';
  $dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
  $user = 'root';
  $password = 'pass';

  //GETで渡された値の受け取り
  $questionId = $_GET['questionId']??''; 
  $questionText = $_GET['question']??'';

  //POSTで渡された値の受け取り
  $PostQuestionId = $_POST['questionId']??'';
  $PostQuestionText = $_POST['question']??'';

  $updatedText = updateQuestion($PostQuestionId, $PostQuestionText);

  var_dump([$PostQuestionId],
  [$PostQuestionText]);

  // 更新ボタンの横にエラーメッセージを出す
  $err = '';
  if ($questionText === '') {
    $err = '編集内容を入力してください。';
  } elseif (mb_strlen($questionText, 'UTF-8') > 256) {
    $err = '文字数を超えています。';
  }

  //更新処理ができた場合はTrueが返ってくるので、その場合は詳細画面に遷移する
  //falseの場合はエラーメッセージを出す。


  //未ログインユーザーはログイン画面に返す

  //sessionが生かせる状態にしないといけない（詳細画面に帰るので）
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
        <form action="questionEdit.php" method="post">
          <input type="hidden" name="questionId" value="<?php echo htmlspecialchars($questionId ?? '', ENT_QUOTES, 'UTF-8'); ?>">
          <div class="form-group">
            <label>質問を編集する</label><br>
        <textarea name="question" class="form-control" rows="5"><?php
          if (!empty($questionId)) {
            $questionData = getQuestionById($questionId);
            echo $questionData['question'];
            } else {
            $updatedQuestionData = getQuestionById($PostQuestionId);
            echo $updatedQuestionData['question'];
            }
              var_dump([$updatedText]);
          ?></textarea>
          </div>
          <div class="form-group">
            <input type="submit" class="btn btn-primary" value="更新">
            <?php if (!empty($err)): ?>
            <span class="error-message"><?= $err ?></span>
            <?php endif; ?>
          </div>
        </form>
        <form action="questionEditBbs.php" method="get">        
          <input type="submit" class="btn btn-primary" value="戻る">
        </form>
        <hr>
        <!-- 本文ここまで -->
    </main>

</body>
</html>