<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="game-play">
    <?php
        include_once "inc/header.php";
        $id = $_GET['id'];
        $game = $pdo->query("SELECT * FROM `games` WHERE `id` = '$id'")->fetch();
    ?>
    <div class="current-game-title"><?=$game['title']?></div>
    <section class="game-area">
        <iframe src="<?=$game['url']?>" frameborder="0"width="500" height="500" class="game-frame"></iframe>
    </section>
    <aside class="game-leaderboard">
        <div class="leaderboard-title">排行榜</div>
        <?php
            $api_url = "http://localhost/02/assets/games/$id/api/pull_score.php";
            $scores = json_decode(@file_get_contents($api_url),true);
            $i = 1;
            if(count($scores) < 1){
                echo "目前尚無分數紀錄";
                exit;
            }
            foreach($scores as $row){
        ?>
        <div class="leaderboard-item">
        <div class="player-rank">
            <?=$i++?>  |  玩家名稱:<?=$row['玩家名稱']?>  |  分數:<?=$row['分數']?>
        </div>
        </div>
        <?php } ?>
    </aside>
    </div>
</body>
</html>