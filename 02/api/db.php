<?php
    $dsn = "mysql:host=localhost;charset=utf8;dbname=web01_db";
    $pdo=new PDO($dsn,'web01','1234');
    session_start();