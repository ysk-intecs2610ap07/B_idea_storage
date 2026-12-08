<?php
session_start();  // セッション開始


include 'function.php';  // 共通の関数ファイル（道具箱）を読み込む


// ログインしていない場合はログイン画面へ
if (!isset($_SESSION['loginId'])) {
    $_SESSION['page']=$_GET['page'];
    header('Location: index.php');
    exit();
}


$err = '';       // エラーメッセージ
$question = '';  // 入力された質問（エラー時に画面に残す）


// 登録ボタンが押されたとき（質問が送られてきたとき）
if (isset($_POST['question'])) {
    $question = $_POST['question'];


 $userId = getUserId($_SESSION['loginId']);
    // 入力チェック：空の場合は登録しない
    if ($question == '') {
        $err = '質問を入力してください';
    } elseif (mb_strlen($question) > 256) {
        $err = '登録できません';
    } else {
        // 道具箱の関数で質問を登録する
        if (addQuestion($userId, $question)) {
            // 登録できたら質問一覧画面へ
            header('Location: questions.php');
            exit();
        } else {
            $err = '登録に失敗しました';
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
<title>質問入力画面 | アイデア倉庫</title>
</head>
<body>
    <?php include('includes/header.php'); ?>
    <main>
        <div class="content_wrap">
            <div class="content">
                <h2>質問を投稿する</h2>
                <form action="questionInput.php" method="post">
                    <div class="textarea_wrap">
                        <textarea name="question" placeholder="ここに質問を入力"><?php echo $question; ?></textarea>
                    </div>
                    <input type="submit" value="登録" class="btn_01">
                    <?php if ($err != ''): ?>
                    <span class="error"><?php echo $err; ?></span>
                    <?php endif; ?>
                </form>
            </div>
            <form action="questions.php" method="get" class="back_wrap">
                <input type="submit" value="戻る" class="btn_02">
            </form>
        </div>
    </main>
    <?php include('includes/footer.php'); ?>
   </main>
</body>
</html>