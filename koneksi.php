<?php
$host = "localhost";
$user = "xirpl3-34";
$pass = "0084792743"; // sesuaikan password MySQL
$db   = "db_xirpl3-34_2";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>