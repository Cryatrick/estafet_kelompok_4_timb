<?php
include "conn.php";
if ($_SERVER["REQUEST_METHOD"]==="POST"){
    $npm=$_POST["mahasiswa_npm"];
    $nama=$_POST["mahasiswa_nama"];
    $prodi=$_POST["mahasiswa_prodi"];
    $foto=$_POST["mahasiswa_pasphoto"];
    $tempat_lahir=$_POST["mahasiswa_tempatlahir"];
    $tanggal_lahir=$_POST["mahasiswa_tanggallahir"]

    $result = mysqli_query($conn, INSERT INTO mahasiswa(npm, nama, prodi, foto, tempat_lahir, tanggal_lahir) VALUES('$npm','$nama','$prodi','$foto'))
} ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>

</head>
<body>
    
</body>
</html>