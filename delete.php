<!-- 岡村　新規作成ファイル -->
<?php
	include "./dba/pgConnection.php"; // 同一フォルダ内の接続管理ファイルを読み込んで、関数を使えるようにする

	$dbh = null;
	$majorCategoryId = $_POST["majorCategoryIdValue"];
	$minorCategoryId = $_POST["minorCategoryIdValue"];
	try{
		global $dbh;
		$dbh = connectToDb();
		$dbh->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION); // DBが正しくデータを受け取れる設定をする
		$erromMsg = "";//エラーメッセージ
		$user_id = 1;	
		
		

    	// delete_confirm.php からPOSTされたIDを取得
		$articleId  = $_POST["articleId"];
		if (isset($_POST["articleId"]) && is_numeric($_POST["articleId"])){
			$deleteArticleId = $_POST['articleId'];
			$stmt = $dbh->prepare(
				"delete from articles  where article_id=:article_id"
			);
			$stmt->bindValue(':article_id', $deleteArticleId, PDO::PARAM_INT);
			//SQLを実行する
			$stmt->execute();
			$deleteSuccess = "該当記事を削除しました。";
		}else {
			// IDが正しく送信されなかった場合のエラーメッセージ
			echo "削除する記事IDが正しくありません。";
		}
		global $dbh; // DBの接続を切れるように明示する
		$dbh = disconnectDb(); // DBの接続を切る
		
	
	
	
	}catch (PDOException $e) {
		echo $e->getMessage(); // 例外の情報が記載された情報を画面に出力する
		disconnectDb(); // DBの接続を切断する
	}

?>
<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charast="utf-8">
	<title>削除完了画面</title>
	<link rel="stylesheet"href="./template/common/css/style.css ">
</head>
<body>
	 <!--ヘッダー埋め込み(絶対パスを指定して読み込む)-->
    <?php require_once(__DIR__ .  "../../dc_tennoji_web_bulletin_board/template/common/header.php") ?>
    <h2 class="confirmation-box">削除完了画面</h2>
    <div class="confirmation-message-container">
        <p class="confirmation-message"><?php echo $deleteSuccess ?></p>
    </div>
   	<div class="button-container">
        <button type="submit" class="back-button" id="back-button">戻る</button>
    </div>
    <input type="hidden" id="majorCategoryId" value="<?php echo $majorCategoryId ?>">
    <input type="hidden" id="minorCategoryId" value="<?php echo $minorCategoryId ?>">

     <?php require_once(__DIR__ . "../../dc_tennoji_web_bulletin_board/template/common/footer.php") ?>
	 <?php include("screen_manager.php") ?>
    <script>
        screenManager()
    </script>
</body>
</html>
