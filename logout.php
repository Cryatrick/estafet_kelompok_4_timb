<!-- dibuat oleh Fahd Khalaf Raissa _ 2532053 -->
<?php
session_start();

session_unset();
session_destroy();

header("Location: index.php");
exit();
?>