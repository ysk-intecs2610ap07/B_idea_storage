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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/reset.css">
<link rel="stylesheet" href="css/common.css">
<link rel="stylesheet" href="css/answer.css">
<title>回答入力画面 | アイデア倉庫</title>
</head>
<body>
    <?php include('includes/header.php'); ?>
    <main>
        <div class="content_wrap">
            <div class="content">
                <div class="question_wrap">
    <h2>質問</h2>
    <div class="q_detail frame01">
    <div class="name"> <p><?php echo $question['name']; ?></p></div>
    <div class="cont"><p><?php echo $question['question']; ?></p></div>
    <div class="date"><p><?php echo $question['date']; ?></p>
  </div></div>

  
<?php /*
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
 */?>

  <div class="answer_wrap">
  <form action="answer.php" method="post">

    <input type="hidden" name="id"
           value="<?php echo $question['id']; ?>">
       <h2>回答を入力</h2>
      <div class="textarea_wrap">   
      <textarea name="answer" class="form-control" rows="5" placeholder="ここに回答を入力"></textarea>
    </div>

  <input type="submit" class="btn_01">
    <!-- $errors にメッセージがある場合、更新ボタンの右側に赤字で表示 -->
            <?php if (!empty($errors)): ?>
            <span class="error-message" style="color: red;"><?= implode(' / ', $errors) ?></span>
            <?php endif; ?>
          </div>
        </form></p>

  </form>

  <form action="detail.php" method="get" class="back_wrap">
    <input type="hidden" name="id"
           value="<?php echo $question['id']; ?>">
    <input type="submit" class="btn_02" value="戻る"></p>
  </form>

</main>
<?php include('includes/footer.php'); ?>
</body>
</html>