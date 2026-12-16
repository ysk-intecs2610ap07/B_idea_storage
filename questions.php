<?php
//header.php C ログアウト logout submit |C ログイン画面 index.php POST 
//A 戻る '' link |A 質問一覧画面 questions.php GET
//セッション開始
session_start();

//関数ファイル接続
include 'includes/function.php';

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

// 1ページ当たり何件表示するかを指定する
$displayCount = 10; // 10件ずつ表示の場合

// 表示するのは何ページか
$pageNum = 1; // 初期値は 1 (getにページ指定がない場合これが使われる)
if (isset($_GET['pageNum']) && $_GET['pageNum'] > 1) { // GETが存在している かつ その値が 1 より大きい場合
    $pageNum = intval($_GET['pageNum']); // 1 以上の数値を入れる
}

// 質問一覧を取得
$questions = getQuestionLimit($pageNum, $displayCount);

//質問一覧取得
// $questions = getQuestion();

?>
<?php include('includes/header.php'); ?>
<div class="content">
    <div class="question_wrap">
        <div class="question_head">
            <div>
                <h2>質問一覧</h2>
            <?php
                //エラーメッセージ(削除処理失敗)
                if ($delete_question === false) {
                    echo hsc('<div class="error">');
                    $err = "質問が削除できませんでした。";
                    echo hsc($err);
                    echo hsc('</div>');
                }
                //エラーメッセージ(削除成功)
                if ($delete_question === true) {
                    echo hsc('<div class="error">');
                    $err = "質問が削除されました。";
                    echo hsc($err);
                    echo hsc('</div>');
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
        <?php if (!empty($questions)): ?>
            <?php foreach ($questions as $question): ?>
            <div class="q_detail frame01" id="q_detail_<?php echo hsc($question['id']); ?>">
                <!-- 【投稿者】 -->
                <div class="name">
                <?php 
                    echo hsc($question['name']);
                ?>
                </div>
                <!-- 【質問文】 -->
                <div class="cont">
                <?php
                    $question_text = $question['question'];
                    $question_text = mb_substr($question_text, 0, 100, "UTF-8");
                    echo nl2br(hsc($question_text));
                    if (mb_strlen($question_text, 'UTF-8') === 100) {
                        echo hsc("...");
                    }
                    // echo nl2br(hsc($question['question'])); 
                ?>
                </div>
                <!--【日付】-->
                <div class="date">
                <?php 
                    $questionDate = $question['date'];
                    echo hsc(date('Y/m/d H:i', strtotime($questionDate)));
                ?>
                </div>
                <div class="horizon">
                    <!--【回答件数】-->
                    <div>
                    <?php 
                        $questionId = hsc($question['id']);
                        $answer = getAnswers($questionId);
                        $answer_counter = count($answer);
                        if ($answer_counter >= 1) {
                            echo hsc($answer_counter . "件の回答");
                        }
                    ?>
                    </div>
                    <!--詳細ボタン |D 質問ID questionId hidden |D 詳細 '' submit |D 質問詳細画面 detail.php GET-->
                    <form action="detail.php" method="GET">
                        <input type="hidden" name="questionId" value="<?php echo hsc($questionId); ?>">
                        <input type="hidden" name="pageNum" value="<?php echo hsc($pageNum); ?>">
                        <input type="submit" value="詳細" class="btn_01">
                    </form>
                    <!--削除ボタン |E 質問ID questionId hidden |E 削除 delete submit |E 質問一覧画面 questions.php POST-->
                    <?php $qId = $question['id'] ?>
                    <?php if ($userID === $question['userId']): ?>
                        <button class="btn_confirm" type="button" onclick="document.getElementById('confirm_<?php echo hsc($qId); ?>').showModal()">削除</button>
                    <?php endif; ?>
                    <dialog id="confirm_<?php echo hsc($qId); ?>" class="confirm_dialog">
                        <p>本当に削除しますか？</p>
                        <form action="questions.php" method="POST">
                            <input type="hidden" name="questionId" value="<?php echo hsc($questionId); ?>">
                            <button class="btn_confirm" type="button" onclick="document.getElementById('confirm_<?php echo hsc($qId); ?>').close()">いいえ</button>
                            <input type="submit" value="削除" class="btn_01 delete">
                        </form>
                    </dialog>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="q_detail">表示する質問がありません。</div>
        <?php endif; ?>
        <!--【終了】質問一覧繰り返し表示-->
    </div>
</div>
<?php displayPager($pageNum, $displayCount); ?>
<?php include('includes/footer.php'); ?>