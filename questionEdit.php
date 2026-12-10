<?php
session_start();
include 'function.php';

// GETまたはPOSTから質問IDを受け取る
$questionId = $_GET['questionId'] ?? ($_POST['questionId'] ?? '');
$questionText = $_GET['question'] ?? '';
$page = $_GET['page'] ?? '';


  if(!isset($_SESSION['loginId'])){
    $_SESSION['page'] = $page;
    header('Location:index.php');
    exit();
  }


//var_dump([$PostQuestionId],
//[$PostQuestionText]);
$questionData = [];
// DBから元の質問データを取得
$originalQuestion = '';
if ($questionId !== '') {
  $questionData = getQuestionById($questionId);
  // 戻り値のキー名が 'question' の場合（違う場合は実際のキー名に変更）
  $originalQuestion = $questionData['question'] ?? '';
}

// フォームに表示する初期値（最初は元の投稿内容）
$question = $originalQuestion;

$userIdCheck = 0;

$loginId = $_SESSION['loginId'];
$loginIdCheck = getUserId($loginId);

$answeredCheck = getAnswersByQuestionId($questionId);

if(!empty($questionData)){
    $userIdCheck = $questionData['userId']; 
}

$errors = [];

// フォームが送信されたときの処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $question = $_POST['question'] ?? '';
  $postQuestionId = $_POST['questionId'] ?? $questionId;

  if ($loginIdCheck !== $userIdCheck) {
    $errors[] = '編集は投稿者本人のみ実行できます。';
  } elseif (trim(mb_convert_kana($question, 's', 'UTF-8')) === '') {
    $errors[] = 'テキストエリアが空白です。内容を入力してください。';
  } elseif ($answeredCheck !== false) {
    $errors[] = 'すでに回答がついている質問は編集できません。';
  }

  // エラーがあれば元の投稿内容に戻す
  if (!empty($errors)) {
    $question = $originalQuestion;
  } else {
    // エラーがなければ更新処理を実行
    $updatedText = updateQuestion($postQuestionId, $question);

    if ($updatedText === true) {
      $_SESSION['questionId'] = $postQuestionId;
      header('Location: detail.php?questionId=' . urlencode((string)$postQuestionId));
      exit();
    } else {
      $errors[] = '更新に失敗しました。';
      $question = $originalQuestion;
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
        <div class="content_wrap">
            <div class="content">
                <h2>質問を編集する</h2>
                <form action="" method = "post">
                    <div class="textarea_wrap">
<textarea name="question" placeholder="ここに質問を入力"><?= nl2br(htmlspecialchars((string)$question, ENT_QUOTES, 'UTF-8')) ?></textarea>
                    </div>
                    <input type="submit" value="更新" class="btn_01">
                    <?php if (!empty($errors)): ?>
                    <span class="error"><?= implode(' / ', $errors) ?></span>
                    <?php endif; ?>
                </form>
            </div>
            <form action="detail.php" class="back_wrap" method = "get">
                <input type="submit" value="戻る" class="btn_02">
            </form>
        </div>
    </main>
    <?php include('includes/footer.php'); ?>
</body>
</html>