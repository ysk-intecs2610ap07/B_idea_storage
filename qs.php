<?php
session_start();
//関数ファイル接続
include 'function.php';

$quest = getQuestion();
?>

<?php
    foreach ($quest as $row) {
    echo $row['name']. "<br>";
    echo $row['question']. "<br>"; 
    echo $row['date']. "<br>";
    }
?>



<?php
?>