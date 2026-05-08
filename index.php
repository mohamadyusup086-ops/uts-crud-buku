<?php
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Data Buku</h2>

    <a href="form.php" class="tambah">+ Tambah Data</a>

    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Tahun</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; ?>
        <?php while($row = mysqli_fetch_assoc($data)) : ?>
        <tr>
            <td><?= $no++; ?></td>

            <td>
                <img src="uploads/<?= $row['foto']; ?>">
            </td>

            <td><?= $row['judul']; ?></td>
            <td><?= $row['pengarang']; ?></td>
            <td><?= $row['tahun_terbit']; ?></td>

            <td>
                <a href="form.php?id=<?= $row['id']; ?>" class="edit">Edit</a>

                <a href="hapus.php?id=<?= $row['id']; ?>"
                   class="hapus"
                   onclick="return confirm('Yakin hapus data?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>
</div>

</body>
</html>