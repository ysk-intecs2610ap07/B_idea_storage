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
        // 関数ファイルの呼び出し
        include "function.php";

        $questionId = 1;
// getQuestion(1,1,testpost,2026,0);

        foreach(getQuestionById($questionId) as $question){
            echo $question."<br>";
        }

            /*
            $userId = 1;
            $questionid = 1;
            $answer = $_GET['answer'];

        addAnswer($userId,$questionid,$answer);
*/
        ?>


        <form action="answer.php" method="get">
            <label>回答</label>
            <textarea name="answer" class="form-control" rows="5"></textarea>
            <input type="submit" class="btn btn-primary btn-block" value="回答を送信">
            <br>
        </form>

    </main>
</body>

</html>