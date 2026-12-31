<?php
include "koneksi.php";

if (isset($_GET["id_pelanggan"])) {
    $id_pelanggan = mysqli_real_escape_string($koneksi, $_GET["id_pelanggan"]);
    mysqli_query($koneksi, "DELETE FROM antrian_servis WHERE id_pelanggan = '$id_pelanggan'");
    $hapus = mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan = '$id_pelanggan'");

    if ($hapus) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: index.php");
    exit;
}