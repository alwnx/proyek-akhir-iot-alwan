<?php
include "koneksi.php";

// terima POST & GET (aman untuk testing)
$suhu = $_POST['suhu'] ?? $_GET['suhu'] ?? null;
$kelembapan = $_POST['kelembapan'] ?? $_GET['kelembapan'] ?? null;

if($suhu === null || $kelembapan === null){
    die("data tidak lengkap");
}

$query = "INSERT INTO data (suhu, kelembapan)
          VALUES ('$suhu', '$kelembapan')";

if(mysqli_query($conn, $query)){
    echo "ok";
} else {
    echo "gagal";
}
