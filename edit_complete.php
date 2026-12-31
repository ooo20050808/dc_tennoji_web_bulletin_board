<!-- 岡村　新規作成ファイル -->
<?php
//編集完了画面
include "./dba/pgConnection.php";  // 同一フォルダ内の接続管理ファイルを読み込んで、関数を使えるようにする
date_default_timezone_set('Asia/Tokyo'); // 投稿日と更新日を日本時間に適用する
$now = new DateTime();
$updatedAt = $now->format('Y-m-d H:i:s');


$articleId = $_POST["articleId"] ;
$editedContent = $_POST["editedContent"]; //編集された内容
$updatedAt = date("Y-m-d H:i:s");
$majorCategoryId = $_POST["majorCategoryIdValue"];
$minorCategoryId = $_POST["minorCategoryIdValue"];
$dbh = null;


try{
    global $dbh;
    $dbh = connectToDb();
    $dbh->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION); // DBが正しくデータを受け取れる設定をする
    $erromMsg = "";//エラーメッセージ
    $user_id = 1;

    if (empty($articleId)) {
        echo "不正なアクセスです。";
        exit;
    }

    $stmt = $dbh->prepare(
        "update articles set  content=:content, updated_at=:updated_at where article_id=:article_id"
    );
    
    
    $stmt->bindValue(":article_id", $articleId, PDO::PARAM_INT);
    $stmt->bindValue(":content", $editedContent, PDO::PARAM_STR);
    $stmt->bindValue(":updated_at", $updatedAt, PDO::PARAM_INT);
    $stmt->execute();
    $editSuccess = "該当記事を編集しました ";
    global $dbh; // DBの接続を切れるように明示する
    $dbh = disconnectDb(); // DBの接続を切る

   
    
} catch (PDOException $e) {
    echo $e->getMessage(); // 例外の情報が記載された情報を画面に出力する
    disconnectDb(); // DBの接続を切断する
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charast="utf-8">
    <title>編集完了画面</title>
    <link rel="stylesheet"href="./template/common/css/style.css ">
</head>
<body>
     <!--ヘッダー埋め込み(絶対パスを指定して読み込む)-->
    <?php require_once(__DIR__ .  "../../dc_tennoji_web_bulletin_board/template/common/header.php") ?>
    <h2 class="confirmation-box">編集完了画面</h2>
    <div class="confirmation-message-container">
        <p class="confirmation-message"><?php echo $editSuccess ?></p>
    </div>
    <div class="button-container">
        <button type="submit" class="back-button" id="back-button">戻る</button>
    </div>
    <input type="hidden" id="majorCategoryId" value="<?php echo $majorCategoryId ?>">
    <input type="hidden" id="minorCategoryId" value="<?php echo $minorCategoryId ?>">

    <?php require_once(__DIR__ .  "../../dc_tennoji_web_bulletin_board/template/common/footer.php") ?>
    <?php include("screen_manager.php") ?>
    <script>
        screenManager()
    </script>
</body>
</html>                                                      

