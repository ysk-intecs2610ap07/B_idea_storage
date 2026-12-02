<?php
    // DBへの接続・PDOインスタンスの生成
    function Connect() {
        $dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
        $user = 'root';
        $password = 'pass';

        $db = new PDO($dsn, $user, $password);
        $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        return $db;
    }

    // 
    function isUser(string $userId, string $userPw): bool {
        $db = Connect();
        $stmt = $db->prepare("");
    }
?>