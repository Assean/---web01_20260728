<?php
    include_once "db.php";
    header("Content-Type: application/json;charset=utf-8");
    
    $list = [];
    $gameid = $_GET['gameid'] ?? '';
    $user   = $_GET['user']   ?? '';
    $score  = $_GET['score']  ?? '';

    // 1. 修正：正確檢查是否有任何一個參數為空值，並加上 exit 阻斷執行
    if ($gameid === '' OR $user === '' OR $score === '') {
        echo json_encode([
            "success" => false,
            "data" => "request query params not found"
        ]);
        exit;
    }

    // 2. 修正：確保 gameid 為數字且範圍在 1 ~ 5 之間
    if (!is_numeric($gameid) OR $gameid >= 6 OR $gameid <= 0) {
        echo json_encode([
            "success" => false,
            "data" => "game not found"
        ]);
        exit;    
    }

    // 3. 修正：檢查分數是否低於或等於 0
    if (!is_numeric($score) OR $score <= 0) {
        echo json_encode([
            "success" => false,
            "data" => "score is below zero or invalid"
        ]);
        exit;    
    }

    // 4. 修正：正確的整數判斷（包含小數點表示不是整數）
    if (strpos((string)$score, '.') !== false) {
        echo json_encode([
            "success" => false,
            "data" => "score is not an integer"
        ]);
        exit;
    }

    // 資料庫寫入動作
    $pdo->exec("INSERT INTO `scores` (`id`, `game_id`, `player_name`, `score`, `created_at`) VALUES (NULL, '$gameid', '$user', '$score', current_timestamp());");
    
    echo json_encode([
        "success" => true,
        "data" => $list
    ]);
    exit;