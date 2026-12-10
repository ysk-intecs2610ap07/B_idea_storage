<?php
    date_default_timezone_set('Asia/Tokyo');
    // DBへの接続・PDOインスタンスの生成
    function Connect() {
        $dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
        $user = 'root';
        $password = 'pass';

        $db = new PDO($dsn, $user, $password);
        $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        return $db;
    }

    // ログインID・パスワードを基に登録ユーザーか確認する
    function isUser($userId, $userPw) {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare("SELECT * FROM user WHERE loginId = :loginId AND password = :password");
            // パラメータを割り当て
            $stmt->bindParam(':loginId', $userId, PDO::PARAM_STR);
            $stmt->bindParam(':password', $userPw, PDO::PARAM_STR);
            // クエリの実行
            $stmt->execute();

            // ユーザーが存在するか確認
            if ($stmt->fetch()) {
                return true;
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }

    // ログインID・パスワードを基にユーザー情報を取得する
    function getUser($userId, $userPw) {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare("SELECT * FROM user WHERE loginId = :loginId AND password = :password");
            // パラメータを割り当て
            $stmt->bindParam(':loginId', $userId, PDO::PARAM_STR);
            $stmt->bindParam(':password', $userPw, PDO::PARAM_STR);
            // クエリの実行
            $stmt->execute();

            // 連想配列で返す、未登録のとき false で返す
            return $stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }

    // 利用者情報をDBに登録する
    function addUser($viewName, $userId, $userPw) {
        // ログインIDとパスワードは組み合わせユニークのため、isUserで同じ組み合わせの登録がないかを確認
        if (isUser($userId, $userPw)) {
            // isUserがtrue 、つまり登録があればfalseを返す
            return false;
        }

        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare("INSERT INTO user (loginId, password, name) VALUES (:loginId, :password, :name)");
            // パラメータを割り当て
            $stmt->bindParam(':loginId', $userId, PDO::PARAM_STR);
            $stmt->bindParam(':password', $userPw, PDO::PARAM_STR);
            $stmt->bindParam(':name', $viewName, PDO::PARAM_STR);
            // クエリの実行
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    // 有効な質問一覧情報を取得する
    function getQuestion() {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare(
                "SELECT question.id, question.userId, user.name, question.question, question.date
                 FROM question
                 INNER JOIN user ON question.userId = user.id
                 WHERE question.deleteFlg = 0
                 ORDER BY question.date DESC, question.id ASC"
            );
            // クエリの実行
            $stmt->execute();

            // 1件ずつ取得して2次元連想配列に格納
            $questions = array();
            while ($row = $stmt->fetch()) {
                $questions[] = $row;
            }
            return $questions;
        } catch (PDOException $e) {
            return false;
        }
    }

    // 有効な質問一覧情報を取得する(ページング機能対応)
    function getQuestionLimit($pageNum, $displayCount) {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare(
                "SELECT question.id, question.userId, user.name, question.question, question.date
                 FROM question
                 INNER JOIN user ON question.userId = user.id
                 WHERE question.deleteFlg = 0
                 ORDER BY question.date DESC, question.id ASC
                 LIMIT :pageNum, :displayCount"
            );
            // パラメータを割り当て
            $pageNum = ($pageNum - 1) * $displayCount;
            $stmt->bindParam(':pageNum', $pageNum, PDO::PARAM_INT);
            $stmt->bindParam(':displayCount', $displayCount, PDO::PARAM_INT);
            // クエリの実行
            $stmt->execute();

            // 1件ずつ取得して2次元連想配列に格納
            $questions = array();
            while ($row = $stmt->fetch()) {
                $questions[] = $row;
            }
            return $questions;
        } catch (PDOException $e) {
            return false;
        }
    }

    // ページング機能が必要であれば表示
    // GETから送られてくるpageNum と、1ページ当たりの表示件数を引数とする
    function displayPager($pageNum, $displayCount) {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成 deleteFlg が 1 のものは除外
            $stmt = $db->prepare(
                "SELECT COUNT(*)
                 FROM question
                 WHERE question.deleteFlg = 0"
            );

            // クエリの実行
            $stmt->execute();
        } catch (PDOException $e) {
            exit('エラー：' . $e->getMessage());
        }
        // 書き込み件数を取得
        $comments = $stmt->fetchColumn();
        // ページ数の計算
        $maxPage = ceil($comments / $displayCount);

        if ($maxPage >= 1) {
            echo '<nav class="pageNavigation"><ul>';
            for ($i = 1; $i <= $maxPage ; $i++) { 
                if ($i === $pageNum) {
                    echo '<li class="pageNavItem currentNavItem">' . $i . '</li>';
                } else {
                    echo '<li class="pageNavItem"><a href="questions.php?pageNum=' . $i . '">' . $i . '</a></li>';
                }
            }
            echo '</ul></nav>';
        }
    }

    // 質問をDBに登録
    function addQuestion($userId, $question) {
        try {
            // DBに接続
            $db = Connect();
            // 登録時点の日時を取得
            $date = date('Y-m-d H:i:s');
            // プリペアドステートメントを作成
            $stmt = $db->prepare("INSERT INTO question (userId, question, date, deleteFlg) VALUES (:userId, :question, :date, 0)");
            // パラメータを割り当て
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':question', $question, PDO::PARAM_STR);
            $stmt->bindParam(':date', $date, PDO::PARAM_STR);
            // クエリの実行
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    // 質問と紐づく回答を論理削除する
    function deleteQuestion($questionId) {
        try {
            // DBに接続
            $db = Connect();
            $db->beginTransaction();

            // 質問を論理削除する
            $stmtQuestion = $db->prepare("UPDATE question SET deleteFlg = 1 WHERE id = :questionId");
            $stmtQuestion->bindParam(':questionId', $questionId, PDO::PARAM_INT);
            $stmtQuestion->execute();

            // 対象の質問IDが存在しなかった（更新行数が0だった）場合は false を返す
            if ($stmtQuestion->rowCount() === 0) {
                $db->rollBack();
                return false;
            }

            // 質問に紐づく回答を論理削除する
            $stmtAnswer = $db->prepare("UPDATE answer SET deleteFlg = 1 WHERE questionId = :questionId");
            $stmtAnswer->bindParam(':questionId', $questionId, PDO::PARAM_INT);
            $stmtAnswer->execute();

            $db->commit();
            return true;

        } catch (PDOException $e) {
            if (isset($db) && $db->inTransaction()) {
                $db->rollBack();
            }
            return false;
        }
    }

    // 質問IDに紐づく質問情報を取得する
    function getQuestionById($questionId) {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare(
                "SELECT question.id, question.userId, user.name, question.question, question.date
                 FROM question
                 INNER JOIN user ON question.userId = user.id
                 WHERE question.id = :questionId AND question.deleteFlg = 0"
            );
            // パラメータを割り当て
            $stmt->bindParam(':questionId', $questionId, PDO::PARAM_INT);
            // クエリの実行
            $stmt->execute();

            // 連想配列で返却
            return $stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }

    // 質問IDに紐づく回答情報を取得する
    function getAnswersByQuestionId($questionId) {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare(
                "SELECT answer.id, answer.questionId, answer.userId, user.name, answer.answer, answer.date
                 FROM answer
                 INNER JOIN user ON answer.userId = user.id
                 WHERE answer.questionId = :questionId AND answer.deleteFlg = 0
                 ORDER BY answer.date DESC, answer.id ASC"
            );
            // パラメータを割り当て
            $stmt->bindParam(':questionId', $questionId, PDO::PARAM_INT);
            // クエリの実行
            $stmt->execute();

            // 1件ずつ取得して2次元連想配列に格納
            $answers = array();
            while ($row = $stmt->fetch()) {
                $answers[] = $row;
            }
            if (empty($answers)) {
                return false;
            }
            return $answers;
        } catch (PDOException $e) {
            return false;
        }
    }

    // 回答をDBに登録する
    function addAnswer($userId, $questionid, $answer) {
        try {
            // DBに接続
            $db = Connect();
            // 登録時点の日時を取得
            $date = date('Y-m-d H:i:s');
            // プリペアドステートメントを作成
            $stmt = $db->prepare("INSERT INTO answer (questionId, userId, answer, date, deleteFlg) VALUES (:questionId, :userId, :answer, :date, 0)");
            // パラメータを割り当て
            $stmt->bindParam(':questionId', $questionid, PDO::PARAM_INT);
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':answer', $answer, PDO::PARAM_STR);
            $stmt->bindParam(':date', $date, PDO::PARAM_STR);
            // クエリの実行
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    // 質問IDに紐づく質問内容を更新する
    function updateQuestion($questionId, $question) {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare("UPDATE question SET question = :question WHERE id = :questionId AND deleteFlg = 0");
            // パラメータを割り当て
            $stmt->bindParam(':question', $question, PDO::PARAM_STR);
            $stmt->bindParam(':questionId', $questionId, PDO::PARAM_INT);
            // クエリの実行
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    // 質問IDに紐づく回答一覧を取得する
    function getAnswers($questionId) {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare(
                "SELECT answer.id, answer.questionId, answer.userId, user.name, answer.answer, answer.date
                 FROM answer
                 INNER JOIN user ON answer.userId = user.id
                 WHERE answer.questionId = :questionId AND answer.deleteFlg = 0
                 ORDER BY answer.date DESC, answer.id ASC"
            );
            // パラメータを割り当て
            $stmt->bindParam(':questionId', $questionId, PDO::PARAM_INT);
            // クエリの実行
            $stmt->execute();

            // 1件ずつ取得して2次元連想配列に格納
            $answers = array();
            while ($row = $stmt->fetch()) {
                $answers[] = $row;
            }
            // 該当なしなら$answersは空配列のまま
            return $answers;
        } catch (PDOException $e) {
            return array();
        }
    }

    // 回答IDに紐づく回答を論理削除する
    function deleteAnswer($answerId) {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare("UPDATE answer SET deleteFlg = 1 WHERE id = :answerId");

            // パラメータを割り当て
            $stmt->bindParam(':answerId', $answerId, PDO::PARAM_INT);

            // クエリの実行
            $stmt->execute();

            // 対象の回答IDが存在しなかった（更新行数が0だった）場合は false を返す
            if ($stmt->rowCount() === 0) {
                return false;
            }

            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    // loginId から userID を取得
    function getUserId($loginId) {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare("SELECT id FROM user WHERE loginId = :loginId");
            // パラメータを割り当て
            $stmt->bindParam(':loginId', $loginId, PDO::PARAM_STR);
            // クエリの実行
            $stmt->execute();

            // 1列目の値を直接取得（未登録時は false が返る）
            $id = $stmt->fetchColumn();

            // 取得できた場合は int にキャスト、未登録なら false を返す
            return $id !== false ? (int)$id : false;
        } catch (PDOException $e) {
            return false;
        }
    }

    // loginId から id と 表示名を取得
    function getUserInfoByLoginId($loginId) {
        try {
            // DBに接続
            $db = Connect();
            // プリペアドステートメントを作成
            $stmt = $db->prepare("SELECT id, name FROM user WHERE loginId = :loginId");
            // パラメータを割り当て
            $stmt->bindParam(':loginId', $loginId, PDO::PARAM_STR);
            // クエリの実行
            $stmt->execute();

            // 連想配列で返却
            return $stmt->fetch();

        } catch (PDOException $e) {
            return false;
        }
    }
?>