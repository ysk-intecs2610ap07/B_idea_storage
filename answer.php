<?php
session_start();

  include "function.php";

  //セッションにidの値が入ってなかったら（ログインしてなければ）
  /*if (!isset($_SESSION['loginId'])){
    //ログイン画面に遷移する
    $_SESSION['page'] = $_GET['page'];
    header('Location:index.php');
    exit;
  }
 */

  // 質問IDを取得
  //POSTでIDが送られたらPOSTから取得
  //POSTになければGETから取得
  $questionId = $_POST['id'] ?? $_GET['id'] ?? null;


  /*foreach(getQuestionById($questionId) as $question){
    echo $question . "<br>";
  }*/

    // 質問IDに紐づく回答一覧を取得する
    function getAnswersByQuestionId($questionId) {

     try {
        // DBに接続
        $db = Connect();

        // SQLを準備
        $stmt = $db->prepare(
            "SELECT answer.id, answer.userId, user.name,
                    answer.answer, answer.date
             FROM answer
             INNER JOIN user ON answer.userId = user.id
             WHERE answer.questionId = :questionId
             AND answer.deleteFlg = 0
             ORDER BY answer.date ASC"
        );

        // パラメータを割り当て
        $stmt->bindParam(':questionId', $questionId, PDO::PARAM_INT);

        // クエリの実行
        $stmt->execute();

        // 回答を配列に格納
        $answers = array();

        while ($row = $stmt->fetch()) {
            $answers[] = $row;
        }

        return $answers;

    } catch (PDOException $e) {
        return false;
    }
}

  try {
    // DBに接続
    $db = connect();

    // 回答登録処理
if (isset($_POST['answer'])) {

    // 回答内容を取得
    $answer = $_POST['answer'];

    // ログインユーザーIDを取得
    //一旦１でやってみる
    /*$userId = $_SESSION['id'];*/
     $userId = 1;

    // 回答を登録
    $result = addAnswer($userId, $questionId, $answer);

    // 登録できた場合 （あとでdetail.phpに変更）
    if ($result) {
        header('Location: answer.php?id=' . $questionId);
        exit();
    } else {
        echo "回答の登録に失敗しました。";
    }
}

    // 質問情報を取得
    $stmt = $db->prepare("
      SELECT question.*, user.name
      FROM question
      JOIN user ON question.userId = user.id
      WHERE question.id = :id");

    // パラメータを割り当て
    $stmt->bindParam(':id', $questionId, PDO::PARAM_INT);

    // クエリの実行
    $stmt->execute();

    // 質問情報を取得
    $question = $stmt->fetch();

     $answers = getAnswersByQuestionId($questionId);

  } catch (PDOException $e) {
    exit("エラー：" . $e->getMessage());
  }


?>



<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>回答入力</title>
  <link rel="stylesheet" href="css/common.css">
</head>

<body>

<main role="main" class="container" style="padding:60px 15px 0">

  <a href="questions.php">アイデア倉庫</a>

  <form action="logout.php" method="post">
    <input type="submit" class="btn btn-primary" value="ログアウト">
  </form>

  <h3>質問</h3>

  <div class="form-group">
    <p><?php echo $question['name']; ?></p>
    <p><?php echo $question['question']; ?></p>
    <p><?php echo $question['date']; ?></p>
  </div>

  <h3>回答一覧</h3>

<?php
if ($answers !== false) {
    foreach ($answers as $answer) {
?>

    <div class="form-group">
        <p><?php echo $answer['name']; ?></p>
        <p><?php echo $answer['answer']; ?></p>
        <p><?php echo $answer['date']; ?></p>
    </div>

<?php
    }
} else {
    echo "回答の取得に失敗しました。";
}
?>


  <form action="answer.php" method="post">

    <input type="hidden" name="id"
           value="<?php echo $question['id']; ?>">

    <div class="form-group">
      <label>回答</label>
      <textarea name="answer" class="form-control" rows="5"></textarea>
    </div>

    <input type="submit" class="btn btn-primary" value="登録">

  </form>

  <form action="detail.php" method="get">
    <input type="hidden" name="id"
           value="<?php echo $question['id']; ?>">

    <input type="submit" class="btn btn-primary" value="戻る">
  </form>

</main>

</body>
</html>