<?php
session_start();

  include "function.php";

    //セッションにidの値が入ってなかったら（ログインしてなければ）
  /*if (!isset($_SESSION['loginId'])){
    //ログイン画面に遷移する　あとで有効にする
    $_SESSION['page'] = $_GET['page'];
    header('Location:index.php');
    exit;
  }
 */

  // 質問IDを取得
  //POSTでIDが送られたらPOSTから取得
  //POSTになければGETから取得
  $questionId = $_POST['id'] ?? $_GET['id'] ?? null;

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

        // データベースから1行ずつデータを順番に取り出し、データがある間ループを繰り返す
        while ($row = $stmt->fetch()) {

        // 取り出した1行分のデータを（$answers）の一番後ろに追加していく
            $answers[] = $row;
        }
        // すべてのデータを詰め込んだ配列（$answers）を、関数の呼び出し元に返す
        return $answers;

    } catch (PDOException $e) {

        // 上の try 処理の中でエラーが起きた場合の処理
        // エラーが発生した証拠として「false」を関数の呼び出し元に返す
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

  // エラー格納用の配列
  $errors = [];

  // 回答登録処理
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer'])) {

      // 回答内容を取得
      $answer = $_POST['answer'];

      // 空欄チェック
      if (trim(mb_convert_kana($answer, 's', 'UTF-8')) === '') {
          $errors[] = 'テキストエリアが空白です。内容を入力してください。';
      }

      // エラーがなければ登録処理
      if (empty($errors)) {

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
              $errors[] = '登録に失敗しました';
          }
      }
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

    // 質問に紐づくすべての回答データを別関数から取得
     $answers = getAnswersByQuestionId($questionId);

  } catch (PDOException $e) {

    // try ブロック内でデータベースのエラーが発生した場合の処理
    // 画面に「エラー：○○」という詳細メッセージを表示し強制終了（exit）
    exit("エラー：" . $e->getMessage());
  }
?>



<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
    <link rel="stylesheet" href="css/common.css">
  <link rel="stylesheet" href="css/answer_css.css">
  <p class ="title"><title>回答入力</title></p>

</head>

<body>

<main role="main" class="container" style="padding:60px 15px 0">

  <a href="questions.php">アイデア倉庫</a>

  <form action="logout.php" method="post">
    <p class ="submit_logout">
      <input type="submit" class="btn btn-primary" value="ログアウト"></p>
  </form>

  <p class ="title"><h3>質問</h3></p>

  <div class="form-group">
    <p><?php echo $question['name']; ?></p>
    <p><?php echo $question['question']; ?></p>
    <p><?php echo $question['date']; ?></p>
  </div>

  <p class ="title"><h3>回答一覧</h3></p>

    

<?php
 // 回答データが取得できているか確認
if ($answers !== false && !empty($answers)) {

    // 回答を1件ずつ取り出す
    foreach ($answers as $answer) {
?>

    <div class="form-group">
        <!-- 回答者の名前 -->
        <p><?php echo htmlspecialchars($answer['name'], ENT_QUOTES, 'UTF-8'); ?></p>

        <!-- 回答内容 -->
        <p><?php echo htmlspecialchars($answer['answer'], ENT_QUOTES, 'UTF-8'); ?></p>

        <!-- 回答日時 -->
        <p><?php echo htmlspecialchars($answer['date'], ENT_QUOTES, 'UTF-8'); ?></p>
    </div>

<?php
    }

} else {
    // 回答がない場合
    echo "回答がありません";
}
 ?>


  <form action="answer.php" method="post">

    <input type="hidden" name="id"
           value="<?php echo $question['id']; ?>">

    <div class="form-group2">
      <label>回答</label><br>
      <textarea name="answer" class="form-control" rows="5"></textarea>
    </div>

    <p class ="submit">
    <input type="submit" class="btn btn-primary" value="登録"></p>
    
    <!-- $errors にメッセージがある場合、更新ボタンの右側に赤字で表示 -->
            <?php if (!empty($errors)): ?>
            <span class="error-message" style="color: red;"><?= implode(' / ', $errors) ?></span>
            <?php endif; ?>
          </div>
        </form></p>

  </form>

  <form action="detail.php" method="get">
    <input type="hidden" name="id"
           value="<?php echo $question['id']; ?>">

<p class ="submit">
    <input type="submit" class="btn btn-primary" value="戻る"></p>
  </form>

</main>

</body>
</html>