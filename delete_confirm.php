<!-- 岡村　新規作成ファイル>
<?php
//削除するか確認するか確認画面//
//削除したいIDを習得
	$articleId  = $_POST["articleId"];
	function getCategoryId() {
			$majorCategoryId = null;
			$minorCategoryId = null;
			if (isset($_POST["majorCategoryId"])){
				$majorCategoryId = $_POST["majorCategoryId"];
			} if (isset($_POST['minorCategoryId'])){
				$minorCategoryId = $_POST['minorCategoryId'];
			} if ($majorCategoryId !==null && $minorCategoryId !== null){
				return array(
					"majorCategoryId"  => $majorCategoryId,
					"minorCategoryId"  => $minorCategoryId
				);
				
			} else if ($majorCategoryId !== null) {
				return array(
					"majorCategoryId" => $majorCategoryId
				);
			} else{

				return array();
			}
		}

		$categoryId = getCategoryId();
		
		if (count($categoryId) === 1){
			$majorCategoryIdValue = $categoryId["majorCategoryId"];
			$minorCategoryIdValue = "";
		} else if (count($categoryId) === 2){
			$majorCategoryIdValue = $categoryId["majorCategoryId"];
			$minorCategoryIdValue = $categoryId["minorCategoryId"];
		}
	if  ($articleId === null){
		echo "該当記事は削除されているか存在していません";
	}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>削除確認画面</title>
    <link rel="stylesheet"href="./template/common/css/style.css ">
</head>
<body>
    <!--ヘッダー埋め込み(絶対パスを指定して読み込む)-->
    <?php require_once(__DIR__ .  "../../dc_tennoji_web_bulletin_board/template/common/header.php") ?>
    <?php echo<<<EOT
		<h2 class="confirmation-box">削除確認画面</h2>
		<div class="confirmation-message-container">
			<p class="confirmation-message">本当にこの投稿を削除しますか？</p>
		</div>
		<div class="button-container">
			<form action="./delete.php" method="post">
				<input type="hidden" name="articleId" value=" $articleId">
				<input type="hidden" name="majorCategoryIdValue" value="$majorCategoryIdValue">
				<input type="hidden" name="minorCategoryIdValue" value="$minorCategoryIdValue">
				<button type="submit" class="delete-button">削除する</button>
			</form>
			<button onclick="history.back()" class="cancel-button">キャンセル</button>
		</div>
	EOT;
	?>
    <?php require_once(__DIR__ .  "../../dc_tennoji_web_bulletin_board/template/common/footer.php") ?>
</body>
</html>