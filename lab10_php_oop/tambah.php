<?php
include 'database.php';
include 'form.php';

$db = new Database();
$form = new Form("tambah.php", "Simpan Data");

if ($_POST) {
    // Tangkap data sesuai kolom database
    $data = [
        'nama' => $_POST['nama'],
        'kategori' => $_POST['kategori'],
        'harga_beli' => $_POST['harga_beli'],
        'harga_jual' => $_POST['harga_jual'],
        'stok' => $_POST['stok'],
        'gambar' => $_POST['gambar']
    ];
    
    $simpan = $db->insert('data_barang', $data);

    if ($simpan) {
        echo "<script>alert('Data berhasil disimpan');window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h3>Tambah Data Barang</h3>
        <?php
        $form->addField("nama", "Nama Barang");
        $form->addField("kategori", "Kategori");
        $form->addField("harga_beli", "Harga Beli");
        $form->addField("harga_jual", "Harga Jual");
        $form->addField("stok", "Stok Barang");
        $form->addField("gambar", "Nama File Gambar (ex: hp.jpg)");
        
        $form->displayForm();
        ?>
        <br>
        <a href="index.php" style="color: #555; font-size: 14px;">&laquo; Kembali</a>
    </div>
</body>
</html>