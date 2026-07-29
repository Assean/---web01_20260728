<?php
    include_once "db.php";
    $pdo->exec("INSERT INTO `form_result` (`id`, `game`, `name`, `email`, `good_or_nono`, `good_text`) VALUES (NULL, '{$_POST['game']}', '{$_POST['name']}', '{$_POST['email']}', '{$_POST['good_or_nono']}', '{$_POST['good_text']}');");
    header("location:../form.php");