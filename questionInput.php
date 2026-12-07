<?php
session_start();  // セッション開始

include 'function.php';  // 共通の関数ファイル（道具箱）を読み込む

// ログインしていない場合はログイン画面へ
if (!isset($_SESSION['loginId'])) {
    header('Location: index.php');
    exit();
}

$err = '';       // エラーメッセージ
$question = '';  // 入力された質問（エラー時に画面に残す）

// 登録ボタンが押されたとき（質問が送られてきたとき）
if (isset($_POST['question'])) {
    $question = $_POST['question'];

    // 入力チェック：空の場合は登録しない
    if ($question == '') {
        $err = '質問を入力してください';
    } elseif (mb_strlen($question) > 256) {
        $err = '登録できません';
    } else {
        var_dump($_SESSION['loginId'], $question);
        exit();



        // 道具箱の関数で質問を登録する
        if (addQuestion($_SESSION['loginId'], $question)) {
            var_dump($question);
            exit();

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
    <link rel="stylesheet" href="css/common.css">
    <title>質問入力画面</title>
</head>

<body>
    <main>
        <p><a href="questions.php">戻る</a></p>
        <form action="index.php" method="post">
            <input type="submit" name="logout" value="ログアウト">
        </form>
        <h1>アイデア倉庫</h1>
        <h2>質問入力画面</h2>
       
        <form action="questionInput.php" method="post">
            <div class="form-group">
                <label>質問を入力する</label><br>
                <textarea name="question" class="form-control" rows="5"><?php echo $question; ?></textarea>
            </div>
            <input type="submit" class="btn btn-primary" value="登録">

            <?php if ($err != ''): ?>
                <span class="error-message" style="color: red;"><?php echo $err; ?></span>
            <?php endif; ?>

        </form>
        <form action="questions.php" method="get">
            <input type="submit" class="btn btn-primary" value="戻る">
        </form>
    </main>
</body>

</html>