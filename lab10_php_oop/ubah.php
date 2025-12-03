<?php
include 'database.php';
include 'form.php';

$db = new Database();
$id = $_GET['id'];
$data_awal = $db->get("data_barang", "id_barang=" . $id);

$form = new Form("ubah.php?id=" . $id, "Update Data");

if ($_POST) {
    $data = [
        'nama' => $_POST['nama'],
        'kategori' => $_POST['kategori'],
        'harga_beli' => $_POST['harga_beli'],
        'harga_jual' => $_POST['harga_jual'],
        'stok' => $_POST['stok'],
        'gambar' => $_POST['gambar']
    ];

    $where = "id_barang=" . $id;
    $update = $db->update("data_barang", $data, $where);

    if ($update) {
        echo "<script>alert('Data berhasil diupdate');window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h3>Ubah Data Barang</h3>
        <?php
        // Parameter ke-3 adalah value (data lama)
        $form->addField("nama", "Nama Barang", $data_awal['nama']);
        $form->addField("kategori", "Kategori", $data_awal['kategori']);
        $form->addField("harga_beli", "Harga Beli", $data_awal['harga_beli']);
        $form->addField("harga_jual", "Harga Jual", $data_awal['harga_jual']);
        $form->addField("stok", "Stok Barang", $data_awal['stok']);
        $form->addField("gambar", "Nama File Gambar", $data_awal['gambar']);
        
        $form->displayForm();
        ?>
        <br>
        <a href="index.php" style="color: #555; font-size: 14px;">&laquo; Kembali</a>
    </div>
</body>
</html>