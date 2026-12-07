<?php
session_start();
//関数ファイル接続
include 'function.php';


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
    
        
<!--質問ボタン-->
 <?php
    if (!isset($_SESSION['id'])) {?>
    <!--未ログイン中-->
    <form action=index.php method="post">
    <input type="submit" value="質問">
    </form>
    <?php } else { ?>
    <!--ログイン中-->
    <a href=questionInput.php><input type="submit" value="質問"></a>
    <?php } ?>


<!--ログアウトボタン-->
<form action="index.php" method="post">
    <input type="submit" 

    <?php if (!isset($_SESSION['id'])) {?>
    echo value="ログイン">

    <?php } else { ?>
    echo value="ログアウト">
    <?php } ?>
    
</form>


<!--質問一覧繰り返し-->
<?php
    $questions = getQuestion();
    // foreach ($questions as $question) {
    // echo "<div>" . $question['name']. "</div>";
    // echo $question['question']. "<br>"; 
    // echo $question['date']. "<br>";
    // }
    // echo '<pre>';
    // var_dump($questions);
    // echo '</pre>';
?>

<?php foreach ($questions as $question): ?>

<div>
    <div><?php echo $question['name']; ?></div>
    <div><?php echo $question['question']; ?></div>
    <div><?php echo $question['date']; ?></div>
    <form action="detail.php" method="GET">
        <input type="hidden" name="questionId" value="<?php echo $question['id']; ?>">
        <input type="submit" value="詳細">
    </form>
</div>

<?php endforeach; ?>



        
       

    </main>
</body>

</html>