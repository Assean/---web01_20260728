<?php
    include_once "db.php";
    $_SESSION['key'] = $pdo->query("SELECT * FROM `users` WHERE `username` LIKE '%{$_POST['key']}%'")->fetchAll();
    header("location:../friends.php");