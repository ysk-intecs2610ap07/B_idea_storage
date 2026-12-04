<?php

//関数ファイル接続
include 'function.php';



//DB接続に使うデータ
$dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8mb4';
$user = 'root';
$password = 'pass';


try {
    //DB接続
    $db = new PDO($dsn, $user, $password);
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    $id = intval($_POST['id']);
    if ($_POST){
    $stmt = $db->prepare("UPDATE question SET deleteFlg = 1");
    $stmt->execute();

    header('Location: /questions.php');
    exit;
}



    //質問一覧用のSQL文
    $stmt = $db->prepare("SELECT * FROM question INNER JOIN user ON question.userId = user.id ORDER BY date DESC");
    $stmt->execute();
} //エラー時 
catch (PDOException $e) {
    exit("エラー:" . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/common.css">
    <title>Document</title>
</head>

<body>
    <main>
        <h1>アイデア倉庫</h1>
        <a href="questionInput.php"><input type="submit" name="questionInput" value="質問"></a>
        <a href="index.php"><input type="submit" name="logout" value="ログアウト"></a>
        <!--質問一覧ここから-->
        <?php while ($row = $stmt->fetch()) { 
            //deleteFlg１の時スキップ
            if($row['deleteFlg'] === 1) { continue; }?>
            <!--deleteFlg０の時処理-->
            <div class="question">

                <div class="questioner"><?php echo $row['loginId'] ? $row['loginId'] : '無名'; ?></div>

                <div class="question_body">
                    <p class="question_text"><?php echo nl2br($row['question']) ?></p>
                </div>

                <div class="question_footer">
                    <!--詳細ボタン-->
                        <?php echo $row['date'] ?>
                        <a href="detail.php"><input type="submit" name="detail" value="詳細"></a>

                        
                        <form action="questions.php" method="post">
                        
                        <input type="submit" name="delete" value="削除">
                        </form>
                </div>
            </div>
        <?php }; ?>
        <!--質問一覧ここまで-->

    </main>
</body>

</html>