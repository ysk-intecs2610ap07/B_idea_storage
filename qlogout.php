<?php
session_start();
//関数ファイル接続
include 'function.php';
?>

<form action="index.php" method="post">
    <input type="submit" 
    
    <?php if (!isset($_SESSION['id'])) {?>
      
    echo value="ログイン">

    <?php } else { ?>

    echo value="ログアウト">

    <?php } ?>
    
</form>