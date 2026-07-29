<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="friends-page">
    <?php
        include_once "inc/header.php";
        if(!isset($_SESSION['user']))exit(header("location:./login.php"));
        $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$_SESSION['user']}'")->fetch();
       
    ?>
        
        <!-- 搜尋 -->
        <div class="friend-search-section">
            <form action="./api/s_f.php" method="post" class="friend-search-form">
                <input type="text" name="key" class="search-input">
                <button class="search-submit-button">搜尋</button>
            </form>
            <div class="search-result-list">
                <?php
                    $result = $_SESSION['key'] ?? [];
                    foreach($result as $row){
                ?>
                <div class="search-result-item">
                    <div class="result-username"><?=$row['username']?></div>
                    <a href="./friend-page.php?username=<?=$row['username']?>" class="view-profile-link">前往個人頁面</a>
                </div>
                <?php } ?>
            </div>
        </div>


        <!-- 好友 -->
        <div class="friend-list-section">
            <div class="section-title h1">好友列表</div>
            <?php
                $friend = $pdo->query("SELECT * FROM `friends` WHERE (`send` = '{$_SESSION['user']}' OR `you` = '{$_SESSION['user']}') AND `status` = 'friend'")->fetchAll();
                foreach($friend as $f){
                if($f['send'] === $_SESSION['user']){
                    $you = $f['you'];
                    $me = $f['send'];
                }else{
                    $you = $f['send'];
                    $me = $f['you'];
                }
                $f_img = $pdo->query("SELECT * FROM `users` WHERE `username` = '$you'")->fetch();
            ?>
            <a href="./friend-page.php?username=<?=$you?>">
                <div class="friend-item">
                    <img src="<?=$f_img['img']?>" width="90" height="120" class="friend-avatar">
                    <div class="friend-name"><?=$f_img['username']?></div>
                </div>
            </a>
            <?php } ?>
        </div>

        <!-- 我收到 -->
        <div class="incoming-requests-section">
            <div class="section-title h1">收到的好友申請</div>
            <?php
                $requests = $pdo->query("SELECT * FROM `friends` WHERE `you` = '{$_SESSION['user']}' AND `status` = 'pending'")->fetchAll();
                foreach($requests as $q){
                $q_img = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$q['send']}'")->fetch();
            ?>
            <div class="request-item">
                <img src="<?=$q_img['img']?>" width="90" height="120" class="request-avatar">
                <div class="request-username"><?=$q_img['username']?></div>
                <button class="accept-request-button" onclick="location.href='./api/friend_yes.php?id=<?=$q['id']?>'">接受</button>
                <button class="reject-request-button" onclick="location.href='./api/friend_no.php?id=<?=$q['id']?>'">拒絕</button>
            </div>
            <?php } ?>
        </div>

        <!-- 我發送 -->
        <div class="sent-requests-section">
            <div class="section-title h1">發送的好友申請</div>
            <?php
                $requests2 = $pdo->query("SELECT * FROM `friends` WHERE `send` = '{$_SESSION['user']}' AND `status` = 'pending'")->fetchAll();
                foreach($requests2 as $q2){
                $q_img2 = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$q2['you']}'")->fetch();
            ?>
            <div class="request-item">
                <img src="<?=$q_img2['img']?>" width="90" height="120" class="request-avatar">
                <div class="request-username"><?=$q_img2['username']?></div>
                <button class="cancel-request-button" onclick="location.href='./api/friend_no.php?id=<?=$q2['id']?>'">取消</button>
            </div>
            <?php } ?>
        </div>

    </div>
</body>
</html>