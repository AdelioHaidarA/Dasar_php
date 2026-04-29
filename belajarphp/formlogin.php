<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <form method="POST">
        <label>Username</label>
    <input type="text" name="username">
        <label>Password</label>
    <input type="password" name="password">
    <button type="submit">submit</button>
    </form>


    <?php
    $username = $_POST['username'];
    $password = $_POST['password'];
    echo "Username : ", $username;
    echo "<br>";
    echo "Password : ", "$password";
    ?>
</body>
</html>