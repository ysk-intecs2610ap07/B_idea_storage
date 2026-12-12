        </div><!-- .content_wrap -->
    </main>
    <footer>©Team B</footer>
    <?php include('includes/fileName.php'); // ファイル名の取得 ?>
    <?php
        // 質問一覧ページのみで JavaScript を記述する
        if ($fileName === 'questions.php' && !empty($questions)):
    ?>
    <script>
    // 目次からのページ内リンクをクリックすると目次が閉じる
    const index_items = document.querySelectorAll('.index_list a');
    const indexbtn = document.getElementById('indexbtn');

    index_items.forEach((link) => {
        link.addEventListener('click', () => {
            indexbtn.checked = false;
        });
    });
    </script>
    <?php endif; ?>
</body>
</html>