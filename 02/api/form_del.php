<?php
    include_once "db.php";
    $pdo->exec("DELETE FROM form_result WHERE `form_result`.`id` = '{$_GET['id']}'");
    header("location:../admin_result.php");