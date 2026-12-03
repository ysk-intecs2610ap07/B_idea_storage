<?php
$num = 10;

$dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
$user = 'root';
$password = 'pass';

try{
    $db = new PDO($dsn, $user, $password);
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    $stmt = $db->prepare("SELECT * FROM question INNER JOIN user ON question.id = user.id; ");
    // $stmt->bindParam(':num', $num, PDO::PARAM_INT);

    $stmt->execute();
}catch (PDOException $e){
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
        <!-- ここにメインコンテンツ（このコメントは消してください。） -->
<?php while ($row = $stmt->fetch()){ ?>
    <div class="question">

        <div class="questioner"><?php echo $row ['loginId']? $row['loginId']:'？'; ?></div>

        <div class="question_body"><p class="question_text"><?php echo nl2br($row['question']) ?></p></div>

        <div class="question_footer"><?php echo $row ['date'] ?></div>
    </div>
<?php } ?>
    </main>
</body>
</html>