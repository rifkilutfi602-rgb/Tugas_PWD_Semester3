<?php
require_once __DIR__ . "/koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="proses_login.php" method ="post">
        <label>Username</label><br>
        <input type="text" name="username" maxlength = "50 require autofokus> id="username"><br>
        <label>Password</label><br>
        <input type="password" name="password" maxlength ="100" id="password"><br>
        <input type="submit" value="Login">
    </form>
</body>
</html>
