<?php

$answer = $_POST["answer"];
$question = $_POST["question"];
$questionId = $question['id'];
$userId = $_POST["userId"];

if ($answer == ""){
    header('Location: answer.php');
    unset($_SESSION['questions'][$questionId]); 
} elseif (Addanswer($userId, $questionId, $answer) == false) {
    unset($_SESSION['questions'][$questionId]); 
   exit();
} else {
    header('Location: detail.php');
    exit();

}    



?>