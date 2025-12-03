<?php
/**
 * Program memanfaatkan Class Form untuk membuat form inputan sederhana.
 **/

include "form.php"; // Memanggil file class library yang tadi dibuat

echo "<html><head><title>Mahasiswa</title></head><body>";

// Membuat objek form baru dengan action kosong dan tombol bernama "Input Form"
$form = new Form("", "Input Form");

// Menambahkan field (kolom isian)
$form->addField("txtnim", "NIM");
$form->addField("txtnama", "Nama");
$form->addField("txtalamat", "Alamat");

echo "<h3>Silahkan isi form berikut ini:</h3>";

// Menampilkan form yang sudah disusun
$form->displayForm();

echo "</body></html>";
?>