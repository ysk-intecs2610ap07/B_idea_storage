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
        <form action="questionEditWrite.php" method="post">
          <div class="form-group">
            <label>質問を編集する</label><br>
            <textarea name="body" class="form-control" rows="5">
                <?php
                // $db = Connect();//関数が届くまではエラーのままでOK
                // $db = getQuestionById();
                /*
                $dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
                $user = 'root';
                $pass = 'pass';*/
                ?>
                </textarea>
          </div>
          <div class="form-group">
          <input type="submit" class="btn btn-primary" value="編集">
          <input type="submit" class="btn btn-primary" value="戻る">
          </div>
        </form>
        <hr>
        
<?php /* while ($row = $stmt->fetch()): ?>
        <div class="card">
          <div class="card-header"><?php echo $row['title']? $row['title']: '（無題）'; ?></div>
          <div class="card-body">
            <p class="card-text"><?php echo nl2br($row['body']) ?></p>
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
<?php endwhile; */?>

<?php
  /*
  try {
    // プリペアドステートメントの作成
    $stmt = $db->prepare("SELECT COUNT(*) FROM bbs");
    // クエリの実行
    $stmt->execute();
  } catch (PDOException $e){
    exit("エラー：" . $e->getMessage());
  }

  // 書き込みの件数を取得
  $comments = $stmt->fetchColumn();
  // ページ数を計算
  $max_page = ceil($comments / $num);
  // ページングの必要性があれば表示
  if ($max_page >= 1){
    echo '<nav><ul class="pagination">';
    for ($i = 1; $i <= $max_page; $i++){
      echo '<li class="page-item"><a class="page-link" href="bbs.php?page='.$i.'">'.$i.'</a></li>';
    }
    echo '</ul></nav>';
  }
*/?>

        <!-- 本文ここまで -->
    </main>
</body>
</html>