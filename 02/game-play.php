<?php
include_once "inc/header.php";

$id = $_GET['id'];

// 1. 讀取 JSON 並解析
$json = json_decode(file_get_contents("assets/games/{$id}/game.json"), true);

// 2. 取得遊戲網址與 API 網址（透過 HTTP 呼叫 API 取得動態排行榜）
$game_url = "assets/" . $json['entry']['url'];
$api_url  = "http://{$_SERVER['HTTP_HOST']}" . dirname($_SERVER['PHP_SELF']) . "/assets/" . $json['score']['pullUrl'];

// 3. 解析 API 回傳資料與資料庫
$scores = json_decode(file_get_contents($api_url), true);
$game   = $pdo->query("SELECT * FROM `games` WHERE `id` = '$id'")->fetch();
?>

<div id="game-play">
    <div class="current-game-title h1"><?= $game['title'] ?></div>
    
    <section class="game-area">
        <iframe src="<?= $game_url ?>" frameborder="0" width="500" height="500" class="game-frame"></iframe>
    </section>

    <!-- 加入 max-height 與 overflow-y: auto 讓 20 筆資料維持在與 iframe 同高度並可滾動 -->
    <aside class="game-leaderboard border p-3 m-3 w-25">
        <div class="leaderboard-title h1">排行榜</div>
        
        <?php foreach ($scores as $i => $row): ?>
            <div class="leaderboard-item">
                <div class="player-rank">
                    <?= $i + 1 ?> | 玩家名稱: <?= $row['玩家名稱'] ?> | 分數: <?= $row['分數'] ?>
                </div>
            </div>
            
        <?php endforeach; ?>
    </aside>
</div>