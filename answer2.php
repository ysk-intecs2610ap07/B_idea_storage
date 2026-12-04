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
    <?php
        try{

        include "function.php";


$db = connect();

$questionId = $_POST['id'];
$answer = $_POST['answer'];
$userId = $_SESSION['id'];

$stmt = $db->prepare("
    INSERT INTO answer
    (userId, questionId, answer)
    VALUES
    (:userId, :questionId, :answer)
");

$stmt->execute([
    ':userId' => $userId,
    ':questionId' => $questionId,
    ':answer' => $answer
]);

header('Location: detail.php?id=' . $questionId);
exit();


        <main role="main" class="container" style="padding:60px 15px 0">
       

        <a href="questions.php">アイデア倉庫</a></p>
        <form action="index.php" method="post">
              <input type="submit" class="btn btn-primary" value="ログアウト"></form>
              <div class="form-group">

           <label>質問</label>
            <input type="text" name="question" class="form-control">
            <input type="hidden" name="id" value="質問ID">
            <textarea name="answer"></textarea>
            <input type="hidden" name="id" value="<?php echo $question['id']; ?>">
        </div>

        <div class="form-group">
            <label>回答</label>
            <textarea name="answer" class="form-control" rows="5"></textarea>
        </div>

        <input type="submit" class="btn btn-primary" value="登録">

    </form>

    <!-- 戻る -->
    <form action="detail.php" method="post">
        <input type="submit" class="btn btn-primary" value="戻る">
    </form>

    <hr>



<?php while ($row = $stmt->fetch()): ?>
        <div class="card">
          <div class="card-header"><?php echo $row['id']? $row['id']: '（無題）'; ?></div>
          <div class="card-body">
            <p class="card-text"><?php echo nl2br($row['answer']) ?></p>
          </div>
          <div class="card-footer">
            <form action="delete.php" method="post" class="form-inline">
            <?php echo $row['name'] ?>
            (<?php echo $row['date'] ?>)
              <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
              <input type="text" name="pass" placeholder="削除パスワード" class="form-control">
              <input type="submit" value="削除" class="btn btn-secondary">
            </form>
          </div>
        </div>
        <hr>
<?php endwhile; ?>


    </main>
</body>
</html>