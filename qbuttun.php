<?php
session_start();
//関数ファイル接続
include 'function.php';
?>


    <?php
    if (!isset($_SESSION['id'])) {?>
      
    <form action=index.php method="post">
    <input type="submit" value="質問">
    </form>

    <?php } else { ?>

    <a href=questionInput.php><input type="submit" value="質問"></a>

    <?php } ?>
