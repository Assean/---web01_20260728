<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="profile-page">
    <?php
        include_once "inc/header.php";
        if(!isset($_SESSION['user']))exit(header("location:./login.php"));
        $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$_SESSION['user']}'")->fetch();
        $username = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$_GET['username']}'")->fetch();
    ?>
        
        <div class="profile-header">
            <div class="profile-username"><?=$username['username']?></div>
            <img src="<?=$username['img']?>" alt="" class="profile-avatar">
            <div class="profile-bio"><?=$username['bio']?></div>
        </div>

        <div class="profile-content">
            <section class="articles">
                <?php
                    $articles = $pdo->query("SELECT * FROM `articles` WHERE `WP` = '{$username['username']}'")->fetchAll();
                    foreach($articles as $row){
                ?>
                <article class="article-item">
                    <div class="article-title"><?=$row['title']?></div>
                    <time class="article-date"><?=$row['date']?></time>
                    <div class="article-excerpt"><?=mb_substr($row['content'],0,10)?></div>
                    <a href="./article.php?id=<?=$row['id']?>" class="article-readmore">閱讀更多</a>
                </article>
                <?php } ?>
            </section>
        </div>

        <div class="profile-friend-actions">
            <?php
                $act = $pdo->query("SELECT * FROM `friends` WHERE (`send` = '{$_SESSION['user']}' AND `you` = '{$username['username']}') OR `send` = '{$username['username']}' AND `you` = '{$_SESSION['user']}'")->fetch();
            ?>
            <?php if($act['status'] === 'friend'){ ?>
                <button onclick="location.href='./api/friend_del.php?id=<?=$act['id']?>'">移除好友</button>
            <?php }elseif($act['status'] === 'pending'){ ?>
                <button onclick="location.href='./api/friend_del_a.php?id=<?=$act['id']?>'">移除申請好友</button>
            <?php }else{ ?>
                <button onclick="location.href='./api/friend_add.php?you=<?=$username['username']?>'">申請好友</button>
            <?php } ?>
        </div>

    </div>
</body>
</html>