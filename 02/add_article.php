<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <?php
        include_once "inc/header.php";
    ?>
    <form action="./api/add_article.php" method="post" class="article-create-form m-5">
        <div class="title">
            <label for="title">文章標題</label>
            <input type="text" name="title" class="article-title-input">
        </div>
        <div class="content">
            <label for="content">文章內容</label>
            <textarea name="content" id="content" cols="30" rows="10" class="article-content-input"></textarea>
        </div>
        <button class="article-submit-button">發布文章</button>
    </form>
</body>
</html>