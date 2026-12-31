<!-- 岡村　新規作成ファイル -->
<?php
//編集するか確認する画面
	$articleId = $_POST["articleId"];
	$editedContent = $_POST["content"]; 
	$updatedAt = $_POST["updatedAt"];
	$majorCategoryIdValue = $_POST["majorCategoryIdValue"];
	$minorCategoryIdValue = $_POST["minorCategoryIdValue"];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <neta charast="utf-8">
    <title>編集確認画面</title>
	<link rel="stylesheet"href="./template/common/css/style.css">
</head>
<body>
    <!-- ヘッダー埋め込み(絶対パスを指定して読み込む-->
	<?php require_once(__DIR__ . "../../dc_tennoji_web_bulletin_board/template/common/header.php")?>
	<?php echo<<<EOT
		<div class="container">
			<h2 class="confirmation-box">編集確認画面</h2>
			<div class="confirmation-message-container">
				<p class="confirmation-message">以下の内容で更新しますか？？</p>
			</div>
			<div class="form-container">
				<form method="post" id="editForm" action="./edit_complete.php" >
					<div>
						<div class="form-group">
							<label for="content" class="content-label">本文：</label>
							<p class="content">$editedContent</p>
						</div>
						<div class="button-wrapper">
							<button type="submit" class="article-edit" id="update-button">更新する</button>
							<button type="button" onclick="history.back()" class="cancel-button">キャンセル</button>
						</div>
					</div>
					<input type="hidden" name="articleId" value="$articleId">
					<input type="hidden" name="updatedAt" value="$updatedAt">
					<input type="hidden" name="editedContent" value="$editedContent">
					<input type="hidden" name="majorCategoryIdValue" value="$majorCategoryIdValue">
					<input type="hidden" name="minorCategoryIdValue" value="$minorCategoryIdValue">
					
				</form>
			</div>
		</div>
	EOT;
	?>
	<?php require_once(__DIR__ .  "../../dc_tennoji_web_bulletin_board/template/common/footer.php") ?>
</body>
</html>