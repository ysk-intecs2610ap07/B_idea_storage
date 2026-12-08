<?php
//セッション開始
session_start();

//関数ファイル接続
include 'function.php';

//ログイン確認
// $loginId = 'testuser1';
$loginId = '';
if (isset($_SESSION['loginId'])) { // セッションにloginId が入っていたら
    $loginId = isset($_SESSION['loginId']);
}
$userID = getUserId($loginId);

//質問削除処理
$delete_question = null;
if (isset($_POST['questionId'])) {
    $questionId = intval($_POST['questionId']);
    $delete_question = deleteQuestion($questionId);
}

//質問一覧取得
$questions = getQuestion();
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/common.css">
    <title>Document</title>
    <link rel="stylesheet" href="questions.css">
</head>

<body>
    <main>
<!--エラーメッセージ(削除処理失敗)-->
    <?php if($delete_question === false): ?>
    <p>削除できませんでした</p>
    <?php endif; ?>

<!--質問ボタン |ページ page hidden |質問  submit |GET-->
<!-- <form action=questionInput.php method="get">
<input type="hidden" name="page" value="questionInput.php">
<input type="submit" value="質問">
</form> -->

<!--ログアウトボタン(ログイン中のみ表示) |ログアウト logout submit |POST-->
<!-- if (isset($_SESSION['loginId'])):  -->
<!-- <form action="logout.php" method="post">
    <input type="submit" value="ログアウト">
</form> -->
<!-- endif; -->

<!--【開始】質問一覧繰り返し表示-->
<?php foreach ($questions as $question): ?>
<div>
    <div><?php echo $question['name']; ?></div>
    <div><?php echo $question['question']; ?></div>
    <div><?php echo $question['date']; ?></div>
    <div>
<!--詳細ボタン |質問ID questionId hidden |詳細  submit |GET-->
        <form action="detail.php" method="GET">
            <input type="hidden" name="questionId" value="<?php echo $question['id']; ?>">
            <input type="submit" value="詳細">
        </form>
<!--削除ボタン |質問ID questionId hidden |削除 delete submit |POST-->
        <?php if ($userID === $question['userId']): ?>
        <form action="questions.php" method="POST">
            <input type="hidden" name="questionId" value="<?php echo $question['id']; ?>">
            <input type="submit" value="削除">
        </form>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>
<!--【終了】質問一覧繰り返し表示-->


        
       

    </main>
</body>

</html>