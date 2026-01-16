<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM mobil WHERE id_mobil=$id");
$r = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $merk = $_POST['merk']; $model = $_POST['model']; $tahun = $_POST['tahun'];
    $harga = $_POST['harga']; $warna = $_POST['warna']; $kondisi = $_POST['kondisi'];
    $pembeli = $_POST['nama_pembeli']; $wa = $_POST['no_wa'];

    if($_FILES['foto']['name']) {
        $foto = $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "img/".$foto);
        mysqli_query($conn, "UPDATE mobil SET foto='$foto' WHERE id_mobil=$id");
    }

    mysqli_query($conn, "UPDATE mobil SET merk='$merk', model='$model', tahun='$tahun', harga='$harga', warna='$warna', kondisi='$kondisi', nama_pelanggan='$pembeli', no_wa='$wa' WHERE id_mobil=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mobil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>✏️ Edit Data Penjualan</h2>
    <form method="POST" enctype="multipart/form-data">
        <fieldset>
            <div class="form-row"><div class="label-text">Unit</div><div class="dots">:</div>
                <input type="text" name="merk" value="<?= $r['merk'] ?>">
                <input type="text" name="model" value="<?= $r['model'] ?>">
            </div>
            <div class="form-row"><div class="label-text">Harga</div><div class="dots">:</div>
                <input type="number" name="harga" value="<?= $r['harga'] ?>">
            </div>
            <div class="form-row"><div class="label-text">Nama Pelanggan</div><div class="dots">:</div>
                <input type="text" name="nama_pembeli" value="<?= $r['nama_pelanggan'] ?>">
            </div>
            <div class="form-row"><div class="label-text">No. WA</div><div class="dots">:</div>
                <input type="text" name="no_wa" value="<?= $r['no_wa'] ?>">
            </div>
            <div class="form-row"><div class="label-text">Foto Baru</div><div class="dots">:</div>
                <input type="file" name="foto">
            </div>
            <button type="submit" name="update" class="btn-primary">UPDATE DATA</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#666; text-decoration:none;">Batal & Kembali</a>
        </fieldset>
    </form>
</div>
</body>
</html>