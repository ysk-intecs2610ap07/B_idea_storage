<header>
    <div class="header_wrap">
        <a href="questions.php"><h1>アイデア倉庫</h1></a>
        <?php
            $fileName = basename($_SERVER['PHP_SELF']);
            if (isset($_SESSION['loginId']) && $fileName !== 'index.php' && $fileName !== 'userAdd.php'):
        ?>
        <form action="logout.php" class="header_part01">
            <input type="submit" value="ログアウト" class="btn_00">
        </form>
        <?php endif; ?>
    </div>
</header>