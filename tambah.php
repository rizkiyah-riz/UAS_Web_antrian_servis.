<?php
include "koneksi.php";

if (isset($_POST['simpan'])){
$nama = $_POST['nama_pelanggan'];
$no_hp = $_POST['no_hp'];

$sql = "INSERT INTO pelanggan (nama_pelanggan, no_hp) VALUES ('$nama', '$no_hp')";

if (mysqli_query($koneksi,$sql)){
    echo"data pelanggan berhasil disimpan.";
} else {
    echo "error: " . $sql . "<br>" . mysqli_error($koneksi);
}

mysqli_close($koneksi);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>tambah pelanggan</h2>

    <form action="simpan.php" method="post">
        nama pelanggan : <br>
        <input type="text" name="nama_pelanggan" required><br><br>
        no,hp : <br>
        <input type="text" name="no_hp" required><br><br>

        <input type="submit" value="simpan">
    </form>
</body>
</html>