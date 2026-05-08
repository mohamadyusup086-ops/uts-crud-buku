<?php
include 'koneksi.php';

$id = $_POST['id'];
$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$tahun = $_POST['tahun'];
$foto_lama = $_POST['foto_lama'];

$namaFoto = $foto_lama;

if($_FILES['foto']['name'] != ""){

    $file = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $ext = pathinfo($file, PATHINFO_EXTENSION);

    $namaFoto = time() . "." . $ext;

    move_uploaded_file($tmp, "uploads/" . $namaFoto);
}

if($id == ""){

    mysqli_query($conn, "INSERT INTO buku VALUES(
        NULL,
        '$judul',
        '$pengarang',
        '$tahun',
        '$namaFoto'
    )");

    echo "
    <script>
        alert('Data berhasil ditambah!');
        window.location='index.php';
    </script>
    ";

}else{

    mysqli_query($conn, "UPDATE buku SET
        judul='$judul',
        pengarang='$pengarang',
        tahun_terbit='$tahun',
        foto='$namaFoto'
        WHERE id='$id'
    ");

    echo "
    <script>
        alert('Data berhasil diupdate!');
        window.location='index.php';
    </script>
    ";
}
?>