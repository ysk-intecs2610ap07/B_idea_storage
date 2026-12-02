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
        <!-- ここにメインコンテンツ（このコメントは消してください。） -->

        <form action="detail.php" method="post">
          <div class="form-group">
            <label>回答</label>
            <input type="text" name="answer" class="form-control">
          </div>
          
          <input type="submit" class="btn btn-primary" value="登録">
        </form>
        <hr>
<?php
include 'addAnswer';
addAnswer (userId , questionid , answer);

?>



    </main>
</body>
</html>