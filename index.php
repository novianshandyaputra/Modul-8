<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membuat Database dan Menampilkan data dari database dengan PHP</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

    <div class="judul">
        <h1>Membuat Koneksi Dengan PHP Dan MySQL</h1>
        <h2>Menampilkan data dari database</h2>
        <h3>www.unipma.ac.id</h3>
    </div>

    <br />

    <br />

    <h3>Data Mahasiswa</h3>

    <table border="1" class="table">
        <tr>
            <th>NPM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kelas</th>
        </tr>

        <?php
        include "Koneksi.php";

        // Mengambil seluruh data dari tabel mahasiswa
        $query_mysql = mysqli_query($koneksi, "SELECT * FROM mahasis")
            or die(mysqli_error($koneksi));

        // Menampilkan setiap baris data ke dalam tabel
        while ($data = mysqli_fetch_array($query_mysql)) {
        ?>
            <tr>
                <td><?php echo $data['Npm']; ?></td>
                <td><?php echo $data['Nama']; ?></td>
                <td><?php echo $data['Alamat']; ?></td>
                <td><?php echo $data['Kelas']; ?></td>
            </tr>
        <?php } ?>
    </table>

</body>

</html>