<?php
include "koneksi.php";

$q = mysqli_query($conn,"
  SELECT suhu, kelembapan, waktu
  FROM data
  ORDER BY id DESC
  LIMIT 1
");

$data = mysqli_fetch_assoc($q);
echo json_encode($data);
