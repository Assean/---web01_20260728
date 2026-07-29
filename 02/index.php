<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="home">
    <?php
        include_once "inc/header.php";
    ?>
    <section class="articles">
        <?php
            $articles = $pdo->query("SELECT * FROM `articles`")->fetchAll();
            foreach($articles as $row){
        ?>
        <article class="article-item border m-3 p-2">
            <div class="article-title">文章標題:<?=$row["title"]?></div>
            <time class="article-date">發佈日期:<?=$row["date"]?></time>
            <div class="article-excerpt">文章摘要:<?=$row["content"]?></div>
            <a href="./article.php?id=<?=$row["id"]?>" class="article-readmore">閱讀更多</a>
        </article>
        <?php } ?>
    </section>
    <aside class="notifications ">
        <div class="notification-item border m-3 p-2">
            <div class="notification-title">通知標題:TEST</div>
            <time class="notification-date">發佈日期:2026/07/28</time>
        </div>
        <div class="notification-item border m-3 p-2">
            <div class="notification-title">通知標題:TEST</div>
            <time class="notification-date">發佈日期:2026/07/28</time>
        </div>
        <div class="notification-item border m-3 p-2">
            <div class="notification-title">通知標題:TEST</div>
            <time class="notification-date">發佈日期:2026/07/28</time>
        </div>
        <div class="notification-item border m-3 p-2">
            <div class="notification-title">通知標題:TEST</div>
            <time class="notification-date">發佈日期:2026/07/28</time>
        </div>
        <div class="notification-item border m-3 p-2">
            <div class="notification-title">通知標題:TEST</div>
            <time class="notification-date">發佈日期:2026/07/28</time>
        </div>
    </aside>
    </div>
</body>
</html>