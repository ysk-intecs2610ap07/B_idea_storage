<?php
session_start();  // セッション開始


include 'includes/function.php';  // 共通の関数ファイル（道具箱）を読み込む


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
        $err = 'テキストエリアが空白です。内容を入力してください。';
    } elseif (mb_strlen($question) > 256) {
        $err = '文字数オーバーです。（256文字以下に収めてください）';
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
<?php include('includes/header.php'); ?>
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
<?php include('includes/footer.php'); ?>