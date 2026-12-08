
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

<h2>DATA MAHASISWA</h2>

<a href="tambah.php">Tambah Data</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>NPM</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Kelas</th>
    </tr>

    <?php
    include "koneksi.php";

    // Mengambil seluruh data mahasiswa
    $query_mysql = mysqli_query($koneksi, "SELECT * FROM mahasis")
        or die(mysqli_error($koneksi));

    // Menampilkan data mahasiswa
    while ($data = mysqli_fetch_array($query_mysql)) {
    ?>

    <tr>
        <td><?php echo $data['Npm']; ?></td>
        <td><?php echo $data['Nama']; ?></td>
        <td><?php echo $data['Alamat']; ?></td>
        <td><?php echo $data['Kelas']; ?></td>
    </tr>

    <?php
    }
    ?>

</table>

</body>
</html>
