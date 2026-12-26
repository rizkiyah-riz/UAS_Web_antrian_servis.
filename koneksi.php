<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_antrian_servis";

$koneksi = mysqli_connect($host,$user,$pass,$db);

if (!$koneksi){
    die("koneksi database gagal: " . mysqli_connect_error());
}
?>