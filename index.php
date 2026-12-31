<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header> 
        <h1>daftar_service</h1>
        <p>sistem informasi pencatatan & antrian servis laptop</p>
    </header>

    <navbar>
    <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="#daftar">Daftar Antrian</a></li>
        <li><a href="tambah.php">Tambah Servis</a></li>
    </ul>
    </navbar>
        
        <div id="daftar">
        <h2>selamat datang di sistem antrian servis</h2>
        <p>Halaman ini digunakan untuk mencatat daftar pelanggan & antrian servis </p>
        <hr>
        <h3>Daftar Antrian Saat Ini</h3>

        <?php
        include "koneksi.php";
        $query = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
        ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>No HP</th>
                    <th>aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if ($query && mysqli_num_rows($query) > 0) {
                    while ($row = mysqli_fetch_assoc($query)) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row["nama_pelanggan"]); ?></td>
                        <td><?php echo htmlspecialchars($row["no_hp"]); ?></td>
                        <td>
                            <a href="hapus.php?id_pelanggan=<?php echo urlencode($row["id_pelanggan"]); ?>" onclick="return confirm('yakin ingin menghapus data ini?');">hapus</a>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="4">Belum ada data antrian.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    

    <footer>
        <p>&copy; 2026 rizkiyah - proyek pemograman web</p>
    </footer>

</body>
</html>
