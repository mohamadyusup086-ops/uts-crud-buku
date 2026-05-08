<?php
include 'koneksi.php';

$id = "";
$judul = "";
$pengarang = "";
$tahun = "";
$foto = "";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
    $data = mysqli_fetch_assoc($query);

    $judul = $data['judul'];
    $pengarang = $data['pengarang'];
    $tahun = $data['tahun_terbit'];
    $foto = $data['foto'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2><?= $id ? 'Edit' : 'Tambah'; ?> Data Buku</h2>

<form action="simpan.php" method="POST" enctype="multipart/form-data" onsubmit="return validasi()">

    <input type="hidden" name="id" value="<?= $id; ?>">
    <input type="hidden" name="foto_lama" value="<?= $foto; ?>">

    <label>Judul Buku</label>
    <input type="text" name="judul" id="judul" value="<?= $judul; ?>">

    <label>Pengarang</label>
    <input type="text" name="pengarang" id="pengarang" value="<?= $pengarang; ?>">

    <label>Tahun Terbit</label>
    <input type="text" name="tahun" id="tahun" value="<?= $tahun; ?>">

    <label>Foto</label>
    <input type="file" name="foto" id="foto">

    <button type="submit" class="tambah">Simpan</button>

</form>

</div>

<script>
function validasi(){

    let judul = document.getElementById('judul').value;
    let pengarang = document.getElementById('pengarang').value;
    let tahun = document.getElementById('tahun').value;
    let foto = document.getElementById('foto').files[0];

    if(judul == "" || pengarang == "" || tahun == ""){
        alert("Semua field wajib diisi!");
        return false;
    }

    if(foto){

        let ekstensi = foto.name.split('.').pop().toLowerCase();

        if(ekstensi != 'jpg' && ekstensi != 'jpeg' && ekstensi != 'png'){
            alert("File harus gambar!");
            return false;
        }

        if(foto.size > 2 * 1024 * 1024){
            alert("Ukuran maksimal 2MB!");
            return false;
        }
    }

    return true;
}
</script>

</body>
</html>