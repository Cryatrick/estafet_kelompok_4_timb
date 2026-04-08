<!-- dibuat oleh Dzaky Alfarisi _2532072 -->
<?php
$host = '10.11.11.78';
$user = 'estafet_user';
$pass = 'Qwerty123$%';
$db = 'estafet_db';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("databse connection failed:".
    mysqli_connect_error());
}