<!-- 岡村　新規作成ファイル -->
<script>
    function screenManager(){
        document.addEventListener('DOMContentLoaded', function(){
        const backButton = document.getElementById("back-button");
        const majorCategoryId = document.getElementById('majorCategoryId');
        const minorCategoryId = document.getElementById('minorCategoryId');

        backButton.addEventListener("click", function(){
            const majorCategoryIdValue = majorCategoryId.value;
            const minorCategoryIdValue = minorCategoryId.value;

            console.log('取得したメインカテゴリーID:', majorCategoryIdValue);
            console.log('取得したサブカテゴリーID:', minorCategoryIdValue);
            
            targetUrl = "";
            if (majorCategoryIdValue && minorCategoryIdValue === ""){
                switch (majorCategoryIdValue){
                    case "1":
                        targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/frontend/frontend-content.php";
                        break;
                    case "2":
                        targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/backend/backend-content.php";
                        break;  
                    case "3":
                        targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/infra/infra-content.php";
                        break;  
                    case "4":
                        targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/games/game-content.php";
                        break;
                    case "5":
                        targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/code/codeTechnic.php";
                        break;
                    case "5": 
                        targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/code/codeTechnic.php";
                        break;
                }
            }
            else if (majorCategoryIdValue && minorCategoryIdValue){
                switch (majorCategoryIdValue){
                    case "1":
                        switch (minorCategoryIdValue){
                            case "1":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/frontend/html-content.php" ;
                                break;
                            case "2":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/frontend/css-content.php";
                                break;
                            case "3":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/frontend/js-content.php";
                                break;
                        }
                        break;
                    case "2":
                        switch (minorCategoryIdValue){
                            case "3":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/backend/backend-js-content.php";
                                break;
                            case "4":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/backend/py-content.php";
                                break;
                            case "5":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/backend/java-content.php";
                                break;
                            case "6":
                                targetUrl  = "../../dc_tennoji_web_bulletin_board/template/contents/backend/rb-content.php";
                                break;
                            case "7":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/backend/php-content.php";
                                break;
                        }
                        break;
                    case "3":
                        switch (minorCategoryIdValue){
                            case "4":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/infra/infra-py-content.php";
                                break;
                            case "5":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/infra/infra-java-content.php";
                                break;
                            case "6":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/infra/infra-rb-content.php";
                                break; 
                        }
                        break;
                    case "4":
                        switch (minorCategoryIdValue) {
                            case "5":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/games/game-java-content.php";
                                break;
                            case "8":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/games/cs-content.php";
                                break;
                            case "9":
                                targetUrl = "../..//dc_tennoji_web_bulletin_board/template/contents/games/cpp-content.php";
                                break;
                            case "10":
                                targetUrl = "../../dc_tennoji_web_bulletin_board/template/contents/games/swift-content.php";
                                break;
                        }
                        break;
                    default:
                        console.warn('不明なメインカテゴリーID:', majorCategory);
                        targetUrl = "./dc_tennoji_web_bulletin_board/index.php"; 
                        break;
                }
            }
            else {
                // majorCategoryもminorCategoryも存在しない場合、または予期しない組み合わせの場合
                console.warn('カテゴリーIDが取得できませんでした。');
                targetUrl = "./dc_tennoji_web_bulletin_board/index.php"; 
            }
            if (targetUrl) {
                window.location.href = targetUrl;
            } else {
                console.error('戻るためのURLが生成されませんでした。');
            }
        });
    });
    }
</script>