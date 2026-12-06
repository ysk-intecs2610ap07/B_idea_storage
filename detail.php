<?php
    session_start();
    include('function.php');

    if (isset($_POST['asnswerId'])) {
        deleteAnswer(intval($_POST['asnswerId']));
    }

    // loginId から userIDを取得
    function getUserId($loginId) {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare("SELECT id FROM user WHERE loginId = :loginId");
            // パラメータを割り当て
            $stmt->bindParam(':loginId', $loginId, PDO::PARAM_STR);
            // クエリの実行
            $stmt->execute();
    
            // 連想配列で返す、未登録のとき false で返す
            return $stmt->fetch()['id'];
        } catch (PDOException $e) {
            return false;
        }
    }

    // セッション内の loginId から userIDを取得
    // loginId = null;
    // $userId = 0;
    // if (isset($_SESSION['loginId'])) {
    //     $loginId = $_SESSION['loginId']; // こっちが本番
    //     $userId = getUserId($loginId);
    // }
    $loginId = 'testuser4'; // 仮の値を入れる用
    $userId = getUserId($loginId); // 仮の値でuserId


    // GET から questionId を取得
    // $questionId = 0;
    // if (isset($_GET['questionId'])) {
    //     $questionId = intval($_GET['questionId']); // こっちが本番
    // }
    $questionId = 6; // 仮の値を入れる用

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
<!-- <link rel="stylesheet" href="css/reset.css"> -->
<link rel="stylesheet" href="css/common.css">
<link rel="stylesheet" href="css/detail.css">
<title>Document</title>
</head>
<body>
    <main>
        <header>
            <h1>アイデア倉庫</h1>
            <?php if (isset($_SESSION['loginId'])): ?>
            <form action="logout.php">
                <input type="submit" value="ログアウト">
            </form>
            <?php elseif (!($loginId === '')): ?>
            <p><?php echo $loginId . '様 ログイン中' ?></p>
            <?php endif; ?>
        </header>

        <div class="content_wrap">
            <div class="content">
                <div class="question_wrap">
                    <h2>質問</h2>
                    <div class="question_detail frame01">
                        <!-- 質問詳細 -->
                        <?php if (!empty($question)): ?>
                        <div class="name"><?php echo $question['name']; ?></div>
                        <div><?php echo $question['question']; ?></div>
                        <div><?php echo $question['date']; ?></div>
                        <div class="horizon">
                            <form action="answer.php" method="GET">
                                <!-- 回答ボタン -->
                                <input type="hidden" name="questionId" value="<?php echo $questionId; ?>">
                                <input type="hidden" name="page" value="answer.php">
                                <input type="submit" value="回答">
                            </form>
                            <?php if (empty($answers)): ?>
                            <form action="questionEdit.php" method="GET">
                                <!-- 編集ボタン -->
                                <input type="hidden" name="questionId" value="<?php echo $questionId; ?>">
                                <input type="hidden" name="page" value="questionEdit.php">
                                <input type="submit" value="編集">
                            </form>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <p>表示する質問がありません。</p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="back">
                    <form action="questions.php" method="GET">
                        <input type="submit" value="質問一覧へ戻る">
                    </form>
                </div>
                <?php if (!empty($answers)): ?>
                <div class="answer_wrap">
                    <!-- 回答一覧 -->
                    <h2>回答</h2>
                    <!-- 回答詳細 -->
                    <?php foreach ($answers as $answer): ?>
                    <div class="answer_detail frame01">
                        <div class="name"><?php echo $answer['name']; ?></div>
                        <div><?php echo $answer['answer']; ?></div>
                        <div><?php echo $answer['date']; ?></div>
                        <?php if ($userId === $answer['userId']): ?>
                        <div class="horizon">
                            <form action="detail.php" method="POST">
                                <input type="hidden" name="asnswerId" value="<?php echo $answer['id']; ?>">
                                <input type="submit" value="削除">
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>

</html>