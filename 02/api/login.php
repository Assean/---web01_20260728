<?php
    include_once "db.php";
    $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$_POST['username']}'")->fetch();
    $pass = $pdo->query("SELECT * FROM `users` WHERE `password` = '{$_POST['password']}' AND `username` = '{$_POST['username']}'")->fetch();
    if($user < 1){
        echo "<script>alert('帳號密碼錯誤');location.href='../login.php'</script>";
        exit;
    }
    if($pass < 1){
        echo "<script>alert('帳號密碼錯誤');location.href='../login.php'</script>";
        exit;
    }
    $_SESSION['user'] = $_POST['username'];
    echo "<script>location.href='../profile.php'</script>";