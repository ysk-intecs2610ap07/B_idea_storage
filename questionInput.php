<?php
session_start();  // セッション開始

// ログインしていない場合はログイン画面へ
if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

$err = '';       // エラーメッセージ
$question = '';  // 入力された質問（エラー時に画面に残す）

// 登録ボタンが押されたとき（POST）
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['question'])) {
    $question = $_POST['question'];

    // 入力チェック：空白の場合は登録しない
    if (trim($question) === '') {
        $err = '質問を入力してください';
    } else {
        // DBに接続
        $dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
        $user = 'root';
        $password = 'pass';

        try {
            $db = new PDO($dsn, $user, $password);
            $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

            // 質問を登録する（created_at と deleteFlg はDBの初期値が入る）
            $stmt = $db->prepare('INSERT INTO question (userId, question) VALUES (:userId, :question)');
            $stmt->bindParam(':userId', $_SESSION['id'], PDO::PARAM_INT);
            $stmt->bindParam(':question', $question, PDO::PARAM_STR);
            $stmt->execute();

            // 登録できたら質問一覧画面へ
            header('Location: questions.php');
            exit();
        } catch (PDOException $e) {
            $err = 'エラー：' . $e->getMessage();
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
        <?php if ($err !== ''): ?>
        <p><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <form action="questionInput.php" method="post">
            <div class="form-group">
                <label>質問を入力する</label><br>
                <textarea name="question" class="form-control" rows="5"><?php echo htmlspecialchars($question, ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
            <input type="submit" class="btn btn-primary" value="登録">
        </form>
        <form action="questions.php" method="get">
            <input type="submit" class="btn btn-primary" value="戻る">
        </form>
    </main>
</body>
</html>
