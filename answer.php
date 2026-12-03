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

include "関数のファイル";

function Addanswer(int $userId, int $questionId, string $answer);
try{

$db = connect();

    //DBの情報を持つもののprepare機能を使用して実行するSQLを用意する
    //prepareの戻り値は実行するSQLの情報を格納したもの
    
    $stmt = $db->prepare( "
    INSERT INTO answers (user_id, question_id, answer) 
            VALUES (:user_id, :question_id, :answer, NOW())");

    $stmt = $db->prepare("SELECT * FROM question  :userID, :question, :date");
    // パラメータを割り当て
    $stmt->bindParam(':userID', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':question', $question, PDO::PARAM_INT);
    $stmt->bindParam(':date', $date, PDO::PARAM_INT);

    //プレースホルダーに値を設定
    //実行するＳＱＬの情報を格納したもののbindParamの機能を使用して値の埋め込み
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':question_id', $questionId, PDO::PARAM_INT);
    $stmt->bindParam(':answer', $answer, PDO::PARAM_STR);
    
    //実行するSQLの情報を格納したもののexecuteの機能を使用してＳＱＬを実行
    return $stmt->execute([
        ':user_id'     => $userId,
        ':question_id' => $questionId,
        ':answer'      => $answer
    ]);
      

    header('Location: bbs.php');
    exit();

} catch (PDOException $e){
    exit('エラー:' . $e->getMessage());
}

?>



    </main>
</body>
</html>