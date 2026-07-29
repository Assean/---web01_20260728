<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="register">
    <?php
        include_once "inc/header.php";
    ?>
    <form action="./api/register.php" method="post" class="register-form m-5">
        <div class="username">
            <label for="username">帳號</label>
            <input type="username" name="username" class="username-input">
        </div>
        <div class="email">
            <label for="email">電子郵件</label>
            <input type="email" name="email" class="email-input">
        </div>
        <div class="password">
            <label for="password">密碼</label>
            <input type="password" name="password" class="password-input">
        </div>
        <div class="c_password">
            <label for="c_password">確認密碼</label>
            <input type="password" name="c_password" class="password-confirm-input">
        </div>
        <button class="register-submit">送出</button>
    </form>
    </div>
</body>
</html>