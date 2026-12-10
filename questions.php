<?php
//header.php C ログアウト logout submit |C ログイン画面 index.php POST 
//A 戻る '' link |A 質問一覧画面 questions.php GET
//セッション開始
session_start();

//関数ファイル接続
include 'function.php';

//ログイン確認
// $_SESSION['loginId'] = 'testuser1';
$loginId = '';
if (isset($_SESSION['loginId'])) { // セッションにloginId が入っていたら
    $loginId = $_SESSION['loginId'];
}
$userID = getUserId($loginId);

//質問削除処理 |E 質問ID questionId hidden |E 削除 delete submit |E 質問一覧画面 questions.php POST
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
<link rel="stylesheet" href="css/reset.css">
<link rel="stylesheet" href="css/common.css">
<link rel="stylesheet" href="css/questions.css">
<title>質問一覧画面 | アイデア倉庫</title>
</head>
<body>
    <main>
        <a href="confirmationPass.php">登録情報の変更</a>
        <div class="content_wrap">
            <div class="content">
                <div class="question_wrap">
                    <div class="question_head">
                        <div>
                            <h2>質問一覧</h2>
                            <?php
                            //エラーメッセージ(削除処理失敗)
                                if($delete_question === false) {
                                    echo '<div class="error">';
                                    $err = "質問が削除できませんでした。";
                                    echo $err;
                                    echo '</div>';
                                }
                            //エラーメッセージ(削除成功)
                                if($delete_question === true) {
                                    echo '<div class="error">';
                                    $err = "質問が削除されました。";
                                    echo $err;
                                    echo '</div>';
                                }
                            ?>
                        </div>
                        <!--質問ボタン |B ページ page hidden |B 質問 '' submit |B 質問入力画面 questionInput.php GET-->
                        <form action=questionInput.php method="GET">
                            <input type="hidden" name="page" value="questionInput.php">
                            <input type="submit" value="質問する" class="btn_01">
                        </form>
                    </div>                    
                    <!--【開始】質問一覧繰り返し表示-->
                    <?php foreach ($questions as $question): ?>
                    <div class="q_detail frame01">
                        <div class="name"><?php echo $question['name']; ?></div>
                        <div class="cont"><?php echo nl2br($question['question']); ?></div>
                        <div class="date"><?php $questionDate = $question['date'];
                        echo date('Y/m/d H:i', strtotime($questionDate)); ?></div>
                        <div class="horizon">
                            <!--詳細ボタン |D 質問ID questionId hidden |D 詳細 '' submit |D 質問詳細画面 detail.php GET-->
                            <form action="detail.php" method="GET">
                                <input type="hidden" name="questionId" value="<?php echo $question['id']; ?>">
                                <input type="submit" value="詳細" class="btn_01">
                            </form>
                            <!--削除ボタン |E 質問ID questionId hidden |E 削除 delete submit |E 質問一覧画面 questions.php POST-->
                            <?php $qId = $question['id'] ?>
                            <?php if ($userID === $question['userId']): ?>
                            <button class="btn_confirm" type="button" onclick="document.getElementById('confirm_<?php echo $qId; ?>').showModal()">削除</button>
                            <?php endif; ?>
                            <dialog id="confirm_<?php echo $qId; ?>" class="confirm_dialog">
                                <p>本当に削除しますか？</p>
                                <form action="questions.php" method="POST">
                                    <input type="hidden" name="questionId" value="<?php echo $question['id']; ?>">
                                    <button class="btn_confirm" type="button" onclick="document.getElementById('confirm_<?php echo $qId; ?>').close()">いいえ</button>
                                    <input type="submit" value="削除" class="btn_01 delete">
                                </form>
                            </dialog>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <!--【終了】質問一覧繰り返し表示-->
                </div>
            </div>
        </div>
    </main>
    <?php include('includes/footer.php'); ?>
</body>
</html>