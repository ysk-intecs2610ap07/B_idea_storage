<?php
    $isLogin = false; // ログイン状態の格納
    $loginStatus = '未ログイン'; // ステータス表示用
    $loginUserName = ''; // ユーザーの表示名
    // phpファイル名の取得・ログインページとユーザー登録ページでは処理しない
    $fileName = basename($_SERVER['PHP_SELF']);
    if (isset($_SESSION['loginId']) && $fileName !== 'index.php' && $fileName !== 'userAdd.php' && $fileName !== 'confirmationPass.php' && $fileName !== 'changeNamePass.php' && $fileName !== 'changeFinish.php') {
        // ログイン状態のチェック・ステータスの更新・表示名を取得
        if (isset($_SESSION['loginId'])) {
            $isLogin = true;
            $loginStatus = 'ログイン中';
            $loginUserName = getUserInfoByLoginId($_SESSION['loginId'])['name'];
        }
    }
?>
<header>
    <div class="header_wrap">
        <a href="questions.php"><h1>アイデア倉庫</h1></a>
        <div>
            <?php if ($fileName === 'questions.php' && !empty($questions)): ?>
            <div class="question_index">
                <input type="checkbox" id="indexbtn">
                <label for="indexbtn"><span>質問の目次</span><span>✕</span></label>
                <div class="popup">
                    <div class="index_title">目次</div>
                    <div class="index_list">
                        <ul>
                            <?php foreach ($questions as $question): ?>
                            <li><a href="<?php echo '#q_detail_' . $question['id']; ?>"><?php echo '<span>' . $question['name'] . '</span>' . $question['question']; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php if ($fileName !== 'index.php' && $fileName !== 'userAdd.php' && $fileName !== 'confirmationPass.php' && $fileName !== 'changeNamePass.php' && $fileName !== 'changeFinish.php'): ?>
            <nav class="header_nav">
                <input type="checkbox" id="navbtn">
                <label for="navbtn"><span>アカウント</span><span>✕</span></label>
                <div class="popup">
                    <div class="status_wrap">
                        <?php if ($isLogin === true): ?>
                        <div class="login_name"><?php echo $loginUserName; ?>&nbsp;様</div>
                        <?php endif; ?>
                        <div class="status">ステータス：<?php echo $loginStatus; ?></div>
                    </div>
                    <div class="link_wrap">
                        <?php if ($isLogin === true): ?>
                        <div><a href="confirmationPass.php">登録情報編集</a></div>
                        <?php endif; ?>
                        <?php if ($isLogin === false): ?>
                        <div><a href="index.php">ログイン</a></div>
                        <?php endif; ?>
                        <?php if ($isLogin === true): ?>
                        <form action="logout.php" method="post">
                            <input type="submit" value="ログアウト">
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</header>
<div class="space"></div>