<?php
include "db.php";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $npm_mahasiswa    = (int) $_POST["nim"];
    $nama   = $_POST["nama"];
    $alamat = $_POST["alamat"];

    $result = mysqli_query($conn,"INSERT INTO mahasiswa (nim, nama,address) VALUES ($nim,'$nama','$alamat')");
    header("Location: index.php");
}
?>