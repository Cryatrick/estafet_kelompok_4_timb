<?php
session_start();

if(isset ($_POST['Login'])){
    $username = $_POST['username'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
</head>

<body>
    <div class="row">
        <form action="login.php" method="post">
    </div>
    <button type="submit" name="Login">Login</button>

</body>
</html>