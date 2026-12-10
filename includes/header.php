<header>
    <div class="header_wrap">
        <a href="questions.php"><h1>アイデア倉庫</h1></a>
        <?php
        $isLogin = false;
        if (isset($_SESSION['loginId'])) {
            $isLogin = true;
        }
        var_dump($isLogin);
        ?>
        <?php
            $fileName = basename($_SERVER['PHP_SELF']);
            if (isset($_SESSION['loginId']) && $fileName !== 'index.php' && $fileName !== 'userAdd.php'):
        ?>
        <form action="logout.php" class="header_part01">
            <input type="submit" value="ログアウト" class="btn_00">
        </form>
        <?php endif; ?>
        <nav class="header_nav">
            <input type="checkbox" id="navbtn">
            <label for="navbtn" class="noto_sans_jp"><span>MENU</span><span>×</span></label>
            <div class="popup">
                <p>〇〇様 ログイン中</p>
                <ul>
                    <li><a href="questions.php">質問一覧</a></li>
                    <?php
                        if ($isLogin === false) {
                            echo '<li><a href="index.php">ログイン</a></li>';
                            }
                        if ($isLogin === true) {
                            echo '<li><a href="confirmationPass.php">プロフィール編集</a></li>';
                        }
                    ?>
                    
                </ul>
                <form action="logout.php" method="post">
                    <input type="submit" value="ログアウト">
                </form>
            </div>
        </nav>
    </div>
</header>
<div class="space"></div>