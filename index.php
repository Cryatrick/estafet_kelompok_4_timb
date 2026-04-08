<!-- dibuat oleh Dzaky Alfarisi _2532072 -->
<?php
include "db.php";
$result = mysqli_query($conn,"SELECT * FROM mahasiswa");
?>

$query = "SELECT * FROM krs";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data KRS</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>

<h2>Data KRS Mahasiswa</h2>

<table>
    <tr>
        <th>NPM</th>
        <th>NAMA</th>
        <th>Prodi</th>
        <th>MAHASISWA PAS POTO</th>
        <th>MAHASISWA IPK</th>
        <th>TEMPAT LAHIR</th>
        <th>Tanggal lahir</th>
    </tr>

    <?php
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>$no</td>
            <td>{$row['nama']}</td>
            <td>{$row['nim']}</td>
            <td>{$row['prodi']}</td>
            <td>{$row['semester']}</td>
            <td>{$row['matkul']}</td>
            <td>{$row['sks']}</td>
        </tr>";
        $no++;
    }
    ?>

</table>

</body>
</html>