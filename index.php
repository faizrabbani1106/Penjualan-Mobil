<?php 
include 'koneksi.php';

if (isset($_POST['kirim'])) {
    $merk = mysqli_real_escape_string($conn, $_POST['merk']);
    $model = mysqli_real_escape_string($conn, $_POST['model']);
    $tahun = $_POST['tahun'];
    $harga = $_POST['harga'];
    $warna = $_POST['warna'];
    $kondisi = $_POST['kondisi'];
    $pembeli = mysqli_real_escape_string($conn, $_POST['nama_pembeli']);
    $wa = $_POST['no_wa'];
    
    $foto = $_FILES['foto']['name'];
    if($foto) {
        move_uploaded_file($_FILES['foto']['tmp_name'], "img/".$foto);
    } else {
        $foto = "default.jpg";
    }

    mysqli_query($conn, "INSERT INTO mobil (merk, model, tahun, harga, warna, kondisi, nama_pelanggan, no_wa, foto) 
    VALUES ('$merk', '$model', '$tahun', '$harga', '$warna', '$kondisi', '$pembeli', '$wa', '$foto')");
    header("Location: index.php");
}

if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM mobil WHERE id_mobil=".$_GET['hapus']);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Katalog Mobil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>🚗 Database Penjualan Mobil</h2>
    <form method="POST" enctype="multipart/form-data">
        <fieldset>
            <legend>Input Unit & Pelanggan</legend>
            <div class="form-row">
                <div class="label-text">Unit Mobil</div><div class="dots">:</div>
                <input type="text" name="merk" placeholder="Merk" required style="width:120px; flex:none; margin-right:10px;">
                <input type="text" name="model" placeholder="Model / Tipe" required>
            </div>
            <div class="form-row">
                <div class="label-text">Tahun & Harga</div><div class="dots">:</div>
                <input type="number" name="tahun" placeholder="YYYY" style="width:100px; flex:none; margin-right:10px;">
                <input type="number" name="harga" placeholder="Harga (IDR)">
            </div>
            <div class="form-row">
                <div class="label-text">Warna & Kondisi</div><div class="dots">:</div>
                <select name="warna" style="margin-right:10px;">
                    <option value="Hitam">Hitam</option><option value="Putih">Putih</option>
                    <option value="Silver">Silver</option><option value="Merah">Merah</option>
                </select>
                <select name="kondisi">
                    <option value="Baru">Baru</option><option value="Bekas">Bekas</option>
                </select>
            </div>
            <div class="form-row">
                <div class="label-text">Nama Pelanggan</div><div class="dots">:</div>
                <input type="text" name="nama_pembeli" placeholder="Nama Lengkap">
            </div>
            <div class="form-row">
                <div class="label-text">WhatsApp</div><div class="dots">:</div>
                <input type="text" name="no_wa" placeholder="08xxxxxxxxxx">
            </div>
            <div class="form-row">
                <div class="label-text">Foto Unit</div><div class="dots">:</div>
                <input type="file" name="foto">
            </div>
            <button type="submit" name="kirim" class="btn-primary">SIMPAN DATA</button>
        </fieldset>
    </form>

    <table>
        <thead><tr><th>Unit</th><th>Harga</th><th>Pelanggan</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php
            $sql = mysqli_query($conn, "SELECT * FROM mobil ORDER BY id_mobil DESC");
            while($r = mysqli_fetch_assoc($sql)) {
                echo "<tr>
                    <td>
                        <div style='display:flex; align-items:center; gap:10px;'>
                            <img src='img/{$r['foto']}' class='thumb'>
                            <div><strong>{$r['merk']}</strong><br><small>{$r['model']}</small></div>
                        </div>
                    </td>
                    <td style='font-weight:bold; color:var(--primary);'>Rp ".number_format($r['harga'])."</td>
                    <td>{$r['nama_pelanggan']}<br><a href='https://wa.me/{$r['no_wa']}' target='_blank' class='wa-link'>📲 Chat WA</a></td>
                    <td>
                        <a href='edit.php?id={$r['id_mobil']}' class='btn-edit'>Edit</a>
                        <a href='?hapus={$r['id_mobil']}' class='btn-del' onclick='return confirm(\"Hapus?\")'>Hapus</a>
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>