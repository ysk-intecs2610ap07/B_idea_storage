<?php
    include('includes/fileName.php'); // ファイル名の取得
    $isLogin = false; // ログイン状態の格納
    $loginStatus = '未ログイン'; // ステータス表示用
    $loginUserName = ''; // ユーザーの表示名
    // ログインページとユーザー登録ページでは処理しない
    if (isset($_SESSION['loginId']) && $fileName !== 'index.php' && $fileName !== 'userAdd.php' && $fileName !== 'confirmationPass.php' && $fileName !== 'changeNamePass.php' && $fileName !== 'changeFinish.php') {
        // ログイン状態のチェック・ステータスの更新・表示名を取得
        if (isset($_SESSION['loginId'])) {
            $isLogin = true;
            $loginStatus = 'ログイン中';
            $loginUserName = getUserInfoByLoginId($_SESSION['loginId'])['name'];
        }
    }

    // 読み込む cssファイル を ページから判定
    $cssFile = match ($fileName) {
        // ログイン関連・登録情報変更関連ページは index_userAdd.css
        'index.php', 'userAdd.php', 'confirmationPass.php', 'changeNamePass.php', 'changeFinish.php' => 'index_userAdd.css',
        // その他は表示中のページと紐づいているため拡張子を変更するのみ
        default => pathinfo($fileName, PATHINFO_FILENAME) . '.css',
    };

    // ページタイトル を ページから判定
    $titleSuffix = ' | アイデア倉庫'; // 末尾に付く共通のサイト名
    $title = match ($fileName) {
        'answer.php' => '回答入力',
        'changeFinish.php' => '変更完了',
        'changeNamePass.php' => '登録情報の変更',
        'confirmationPass.php' => 'パスワード確認',
        'detail.php' => '質問詳細',
        'index.php' => 'ログイン',
        'questionEdit.php' => '質問編集',
        'questionInput.php' => '質問入力',
        'questions.php' => '質問一覧',
        'userAdd.php' => '利用者登録',
        default => null,
    };
    $title = $title . $titleSuffix; // 末尾を結合
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/reset.css">
<link rel="stylesheet" href="css/common.css?20261214">
<link rel="stylesheet" href="css/<?php echo $cssFile; ?>?20261214">
<title><?php echo $title; ?></title>
</head>
<body>
    <header>
        <div class="header_wrap">
            <a href="questions.php"><h1>アイデア倉庫</h1></a>
            <div>
                <?php if ($fileName === 'questions.php' && !empty($questions)): ?>
                <!-- 目次機能 ここから -->
                <div class="question_index">
                    <input type="checkbox" id="indexbtn"> <!-- 目次表示ボタン -->
                    <label for="indexbtn"><span>質問の目次</span><span>✕</span></label>
                    <div class="popup"> <!-- 目次本体 -->
                        <div class="index_title">目次</div>
                        <div class="index_list">
                            <ul>
                                <?php foreach ($questions as $question): ?>
                                <li><a href="<?php echo '#q_detail_' . hsc($question['id']); ?>"><?php echo '<span>' . hsc($question['name']) . '</span>' . hsc($question['question']); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- 目次機能 ここまで -->
                <?php endif; ?>
                <?php if ($fileName !== 'index.php' && $fileName !== 'userAdd.php' && $fileName !== 'confirmationPass.php' && $fileName !== 'changeNamePass.php' && $fileName !== 'changeFinish.php'): ?>
                <!-- ログイン関連情報ポップアップ ここから -->
                <nav class="header_nav">
                    <input type="checkbox" id="navbtn">
                    <label for="navbtn"><span>アカウント</span><span>✕</span></label> <!-- 関連情報ポップアップボタン -->
                    <div class="popup"> <!-- ポップアップ本体 -->
                        <div class="status_wrap">
                            <?php if ($isLogin === true): ?>
                            <div class="login_name"><?php echo hsc($loginUserName); ?>&nbsp;様</div>
                            <?php endif; ?>
                            <div class="status">ステータス：<?php echo $loginStatus; ?></div>
                        </div>
                        <div class="link_wrap">
                            <?php if ($isLogin === true): ?> <!-- ログイン時 -->
                            <div><a href="confirmationPass.php">登録情報編集</a></div>
                            <?php endif; ?>
                            <?php if ($isLogin === false): ?> <!-- 未ログイン時 -->
                            <div><a href="index.php">ログイン</a></div>
                            <?php endif; ?>
                            <?php if ($isLogin === true): ?><!-- ログイン時 -->
                            <form action="logout.php" method="post">
                                <input type="submit" value="ログアウト">
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </nav>
                <!-- ログイン関連情報ポップアップ ここまで -->
                <?php endif; ?>
            </div>
        </div>
    </header>
    <div class="space"></div> <!-- レイアウト維持用 空の要素 -->
    <main>
        <div class="content_wrap">