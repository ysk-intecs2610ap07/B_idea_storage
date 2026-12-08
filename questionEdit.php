<?php
  session_start();
  include 'function.php';
  $dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
  $user = 'root';
  $password = 'pass';


  // GETまたはPOSTから質問IDを受け取る
  $questionId = $_GET['questionId'] ?? ($_POST['questionId'] ?? '');
  $questionText = $_GET['question'] ?? '';
  $page = $_GET['page'] ?? '';
 
  /*
  if(!isset($_SESSION['loginId'])){
    $_SESSION['page'] = $page;
    header('index.php');
    exit();
  }
*/

  //var_dump([$PostQuestionId],
  //[$PostQuestionText]);

// DBから元の質問データを取得
  $originalQuestion = '';
  if ($questionId !== '') {
      $questionData = getQuestionById($questionId);
      // 戻り値のキー名が 'question' の場合（違う場合は実際のキー名に変更）
      $originalQuestion = $questionData['question'] ?? '';
  }

  // フォームに表示する初期値（最初は元の投稿内容）
  $question = $originalQuestion;

  $errors = [];

// フォームが送信されたときの処理
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 値を受け取る（未送信の場合は空文字にする）
    $question = $_POST['question'] ?? '';

// 空白チェック（前後の全角・半角スペースを除去して空かどうか判定）
      if (trim(mb_convert_kana($question, 's', 'UTF-8')) === '') {
          $errors[] = 'テキストエリアが空白です。内容を入力してください。';
          // 更新処理は行わず、元の投稿内容に戻す
          $question = $originalQuestion;
      }


// エラーがなければ更新処理を実行
if (empty($errors)) {
        $PostQuestionId = $_POST['questionId'] ?? $questionId;
        $PostQuestionText = $_POST['question'] ?? '';

        $updatedText = updateQuestion($PostQuestionId, $PostQuestionText);
        if ($updatedText === true) {
          // 更新成功時はセッションに完了メッセージを保存し、詳細ページへリダイレクト
            $_SESSION['questionId'] = $PostQuestionId;
            header('Location: questionEditBbs.php?questionId=' . $PostQuestionId);//結合時はdetail.phpに遷移するようにする
            exit;
        } else {
          // 更新失敗時（falseなど）はエラー配列にメッセージを追加し、元の投稿内容を戻す
            $errors[] = '更新に失敗しました。';
        }
    }
  }
  ?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/reset.css">
<link rel="stylesheet" href="css/common.css">
<link rel="stylesheet" href="css/questionInput.css">
<title>質問編集画面 | アイデア倉庫</title>
</head>
<body>
      <?php include('includes/header.php'); ?>
    <main>
        <form action="" method="post">
          <input type="hidden" name="questionId" value="<?php echo htmlspecialchars($questionId ?? '', ENT_QUOTES, 'UTF-8'); ?>">
          <div class="form-group">
            <h2>質問を編集する</h2><br>
            <!-- テキストエリアには現在の $question（エラー時は $originalQuestion に戻った値）を表示 -->
<textarea name="question" class="form-control" rows="5">
<?= $question ?>
</textarea>
          </div>
<div class="form-group">
            <input type="submit" class="btn btn-primary" value="更新">
            <!-- $errors にメッセージがある場合、更新ボタンの右側に赤字で表示 -->
            <?php if (!empty($errors)): ?>
            <span class="error-message" style="color: red;"><?= implode(' / ', $errors) ?></span>
            <?php endif; ?>
          </div>
        </form>
        <!-- 前の画面へ戻るフォーム -->
        <form action="detail.php" method="get" class="back_wrap">        
          <input type="submit" class="btn btn-primary" value="戻る" class="btn_02">
        </form>
        <hr>
    </main>
    <?php include('includes/footer.php'); ?>
</body>
</html>