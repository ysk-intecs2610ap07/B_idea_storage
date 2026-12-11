<?php
    session_start();
    include('function.php');

    $deleteAnswer = null;
    if (isset($_POST['answerId'])) {
        $deleteAnswer = deleteAnswer(intval($_POST['answerId']));
    }

    // セッション内の loginId から userIDを取得
    $loginId = null;
    $userId = 0;
    if (isset($_SESSION['loginId'])) {
        $loginId = $_SESSION['loginId'];
        $userId = getUserId($loginId);
    }

    $userId = getUserId($loginId); // userId をセッションから取得

    // セッション内、GET、POST から questionId を取得
    $questionId = null;
    if (isset($_SESSION['questionId'])) {
        $questionId = intval($_SESSION['questionId']);
    } 
    if (isset($_GET['questionId'])) {
        $questionId = intval($_GET['questionId']);
    }
    if (isset($_POST['questionId'])) {
        $questionId = intval($_POST['questionId']);
    }

    // セッションに questionId をセット
    $_SESSION['questionId'] = $questionId;

    // 質問一覧の何ページ目から来たかを セッション から受け取る
    $pageNum = null;
    if (isset($_SESSION['pageNum'])) {
        $pageNum = intval($_SESSION['pageNum']);
    }

    // 質問一覧の何ページ目から来たかを GET から受け取る
    if (isset($_GET['pageNum'])) {
        $pageNum = intval($_GET['pageNum']);
        $_SESSION['pageNum'] = $pageNum; // セッションに格納
    }

    // GET で受け取った questionId から 質問情報を取得（連想配列）
    $question = getQuestionById($questionId);

    // GET で受け取った questionId に紐づく 回答情報を取得（2次元連想配列）
    $answers = getAnswersByQuestionId($questionId);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/reset.css">
<link rel="stylesheet" href="css/common.css?202612102050">
<link rel="stylesheet" href="css/detail.css?202612102050">
<title>質問詳細画面 | アイデア倉庫</title>
</head>
<body>
    <?php include('includes/header.php'); ?>
    <main>
        <div class="content_wrap">
            <div class="content">
                <div class="question_wrap">
                    <div class="question_head">
                        <h2>質問</h2>
                        <?php
                            if ($deleteAnswer === true) {
                                echo '<div class="error">回答が削除されました。</div>';
                            } elseif ($deleteAnswer === false) {
                                echo '<div class="error">回答が削除できませんでした。</div>';
                            }
                        ?>
                    </div>
                    <div class="q_detail frame01">
                        <!-- 質問詳細 -->
                        <?php if (!empty($question)):
                            $questionDate = $question['date'];
                        ?>
                        <div class="name"><?php echo $question['name']; ?></div>
                        <div class="cont"><?php echo nl2br($question['question']); ?></div>
                        <div class="date"><?php echo date('Y/m/d H:i', strtotime($questionDate)); ?></div>
                        <div class="horizon">
                            <form action="answer.php" method="GET">
                                <!-- 回答ボタン -->
                                <input type="hidden" name="questionId" value="<?php echo $questionId; ?>">
                                <input type="hidden" name="page" value="answer.php">
                                <input type="submit" value="回答" class="btn_01">
                            </form>
                            <?php if (empty($answers) && $userId === $question['userId']): ?>
                            <form action="questionEdit.php" method="GET">
                                <!-- 編集ボタン -->
                                <input type="hidden" name="questionId" value="<?php echo $questionId; ?>">
                                <input type="hidden" name="page" value="questionEdit.php">
                                <input type="submit" value="編集" class="btn_01 edit">
                            </form>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <p>表示する質問がありません。</p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="back">
                    <form action="questions.php<?php if (isset($questionId)) {echo '#q_detail_' . $questionId;} ?>" method="GET">
                        <?php if (isset($pageNum)): ?>
                        <input type="hidden" name="pageNum" value="<?php echo $pageNum; ?>">
                        <?php endif; ?>
                        <input type="submit" value="質問一覧へ戻る" class="btn_01">
                    </form>
                </div>
                <?php if (!empty($answers)): ?>
                <div class="answer_wrap">
                    <!-- 回答一覧 -->
                    <h2>回答</h2>
                    <!-- 回答詳細 -->
                    <?php
                        foreach ($answers as $answer):
                        $answerDate = $answer['date'];
                    ?>
                    <div class="a_detail frame01">
                        <div class="name"><?php echo $answer['name']; ?></div>
                        <div class="cont"><?php echo nl2br($answer['answer']); ?></div>
                        <div class="date"><?php echo date('Y/m/d H:i', strtotime($answerDate)); ?></div>
                        <?php if ($userId === $answer['userId']): ?>
                        <div class="horizon">
                            <?php $aId = $answer['id'] ?>
                            <button class="btn_confirm" type="button" onclick="document.getElementById('confirm_<?php echo $aId; ?>').showModal()">削除</button>
                            <dialog id="confirm_<?php echo $aId; ?>" class="confirm_dialog">
                                <p>本当に削除しますか？</p>
                                <form action="detail.php" method="POST">
                                    <input type="hidden" name="questionId" value="<?php echo $question['id']; ?>">
                                    <input type="hidden" name="answerId" value="<?php echo $aId; ?>">
                                    <button class="btn_confirm" type="button" onclick="document.getElementById('confirm_<?php echo $aId; ?>').close()">いいえ</button>
                                    <input type="submit" value="削除" class="btn_01 delete">
                                </form>
                            </dialog>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    <?php include('includes/footer.php'); ?>
</body>
</html>