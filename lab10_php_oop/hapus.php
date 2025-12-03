<?php
include 'database.php';
$db = new Database();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $filter = "id_barang=" . $id;
    
    // Pastikan fungsi delete di database.php sudah ada WHERE-nya
    $hapus = $db->delete("data_barang", $filter);

    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus');window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data');window.location.href='index.php';</script>";
    }
}
?>