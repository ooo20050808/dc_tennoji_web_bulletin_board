<!-- 岡村　新規作成ファイル -->
<?php
	$articleId = $_POST["articleId"];
	$content = $_POST["content"];
	$updatedAt = $_POST["updatedAt"];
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

	$a = $majorCategoryIdValue;
	$b = $minorCategoryIdValue;
	
	
	if ($articleId === null){
		echo "該当記事は削除されているか存在していません";
	} else if  ($content === null){
		echo "該当記事は削除されているか存在していません";
	}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charaset="utf-8">
	<title>編集画面</title>
	<link rel="stylesheet"href="./template/common/css/style.css">
</head>
<body>
	<!-- ヘッダー埋め込み(絶対パスを指定して読み込む-->
	<?php require_once(__DIR__ . "../../dc_tennoji_web_bulletin_board/template/common/header.php")?>
	<?php echo<<<EOT
		<div class="container">
			<div class="confirmation-message-container">
				<p class="confirmation-message">更新内容を入力してください</p>
			</div>
			<div class="form-container">  
				<form method="post" id="edit-form" action="./edit_confirm.php">
					<div class="form-group">
						<label for="content" class="content-label">本文：</label>
						<textarea id="content" name="content" class="content-textarea" rows="10" cols="50">$content</textarea>
					</div>
					<input type="hidden" name="articleId" value="$articleId">
					<input type="hidden" name="updatedAt" value="$updatedAt">
					<input type="hidden" name="updatedAt" value="$updatedAt">
					<input type="hidden" name="majorCategoryIdValue" value="$majorCategoryIdValue">
					<input type="hidden" name="minorCategoryIdValue" value="$minorCategoryIdValue">
					<div class="button-wrapper">
						<button type="submit" class="article-edit" id='update-button'>更新する</button>
						<button type="button" onclick="history.back()" class="article-delete">キャンセル</button>
					</div>
				</form>
			</div>
		</div>
	EOT;
	?>
	<?php require_once(__DIR__ . "../../dc_tennoji_web_bulletin_board/template/common/footer.php")?>
		<script>
			const editForm = document.getElementById('edit-form');
			const content = document.getElementById('content').value;
			const button = document.getElementById('update-button');
			
			button.addEventListener('click', function() {
				const editContent = document.getElementById('content').value;
				if (editContent === content){ //内容が更新されなかった場合
					alert('内容は更新されていません。');
					event.preventDefault(); // フォームの送信をキャンセル
				}
				else if (editContent === "") { // 更新内容が空文字だった場合
					alert('更新内容を入力してください');
					event.preventDefault(); 
				}
				else{
					window.location.href = 'confirm.php';
				}
			});

	</script>
</body>
</html>