# lab10web
# Laporan Praktikum 10: Pemrograman Web (PHP OOP)



 **Nama** M. Ridho Febrian 
 
 **NIM**  312410500
 
 **Kelas**  TI.24.A.5 
 
 **Program Studi**  Teknik Informatika 
 
 **Mata Kuliah**  Pemrograman Web 

---

## 1. Pendahuluan
Pada praktikum ke-10 ini, saya mempelajari konsep **Object-Oriented Programming (OOP)** dalam PHP. Fokus utama saya adalah mengubah pola penulisan kode yang sebelumnya prosedural menjadi berbasis *Object* dan *Class*.

Tugas utama yang saya kerjakan dalam proyek ini adalah mengimplementasikan **Modularisasi**, yaitu memecah program menjadi komponen-komponen kecil (Library) agar bisa digunakan kembali (*reusable*). Saya membuat dua library utama, yaitu untuk menangani **Form HTML** dan **Koneksi Database**.

---

## 2. Struktur Folder Proyek Saya
Berikut adalah susunan folder dan file yang saya bangun dalam tugas ini:

```text
lab10_php_oop/
├── img/                <-- Folder tempat saya menyimpan screenshot bukti praktikum
├── config.php          <-- File konfigurasi database (Host, User, Pass, DB Name)
├── database.php        <-- Class Library yang saya buat untuk menangani operasi Database
├── form.php            <-- Class Library untuk men-generate elemen Form HTML otomatis
├── index.php           <-- Halaman Utama (Menampilkan Data Barang)
├── tambah.php          <-- Halaman Tambah Data
├── ubah.php            <-- Halaman Edit Data
├── hapus.php           <-- Script Hapus Data
├── mobil.php           <-- File latihan dasar saya dalam membuat Class dan Object
├── form_input.php      <-- File latihan implementasi Class Form
├── style.css           <-- File CSS buatan saya untuk mempercantik tampilan
└── README.md           <-- Laporan dokumentasi ini
```
---

## 3. Penjelasan Teknis (Analisis Kode)
A. Pemahaman Dasar OOP (Class Mobil)
Sebagai langkah awal, saya membuat file mobil.php. Di sini saya belajar mendefinisikan:

Class: Cetakan dasar (Blueprint).

Property: Variabel milik class (seperti warna, merk).

Method: Fungsi/perilaku class (seperti gantiWarna()).

Object: Hasil cetakan nyata dari class tersebut.

B. Modularisasi Database (database.php)
Saya membuat class Database agar saya tidak perlu menulis ulang sintaks mysqli_connect di setiap halaman.

Constructor: Saya menggunakan __construct() agar koneksi database otomatis terbuka begitu objek dibuat.

Dynamic Query: Saya merancang method insert(), update(), dan delete() agar bisa menerima data dalam bentuk Array. Dengan begitu, query SQL akan disusun secara otomatis oleh program, meminimalisir kesalahan penulisan SQL manual.

C. Modularisasi Form (form.php)
Untuk mempermudah pembuatan antarmuka input, saya membuat library Form.

Dengan method addField(), saya bisa menambahkan inputan (seperti Nama, Harga, Stok) dengan cepat.

Method displayForm() kemudian akan merender array inputan tersebut menjadi tabel HTML yang rapi.

## 4. Implementasi CRUD (Create, Read, Update, Delete)
Bagian ini adalah hasil implementasi tugas utama saya, di mana saya menggabungkan class Database dan class Form untuk mengelola data barang.

1. Tampilan Utama (Read)
Pada file index.php, saya memanggil class Database untuk melakukan query SELECT dan menampilkannya dalam tabel. Saya juga menambahkan CSS agar tampilannya lebih menarik.

2. Tambah Data (Create)
Di tambah.php, saya menggunakan class Form untuk membuat form input. Data yang disubmit akan diproses oleh method $db->insert() yang telah saya siapkan di library database.

3. Ubah Data (Update)
Pada fitur ubah (ubah.php), saya memanfaatkan logika OOP untuk mengambil data lama menggunakan method $db->get(), lalu memasukkannya kembali ke dalam form agar mudah diedit oleh pengguna.

4.  Kesimpulan
Setelah menyelesaikan praktikum ini, saya menyimpulkan bahwa:

Kode Lebih Rapi: Dengan OOP, kode program saya menjadi lebih terstruktur dan mudah dibaca dibandingkan metode prosedural.

Reusable (Dapat Digunakan Kembali): Library database.php dan form.php yang saya buat sekarang bisa saya pakai lagi untuk proyek-proyek selanjutnya tanpa harus membuatnya dari nol.

Efisiensi: Penggunaan class library mengurangi pengulangan kode (redundancy), sehingga proses maintenance menjadi jauh lebih cepat.

## 📸 Dokumentasi & Screenshot

Berikut adalah bukti implementasi kode program yang telah dijalankan.

### 1. Output Latihan Class Mobil
Program menampilkan objek mobil dan perubahan warnanya.
<img src="lab10_php_oop/images/tampilan1.png" width="700">

### 2. Output Latihan Class Form
Tampilan form input sederhana yang dibuat menggunakan library `form.php`.
<img src="lab10_php_oop/images/tampilan2.png" width="700">

### 3. Tampilan Utama (Data Barang)
Implementasi modularisasi database untuk menampilkan data barang dengan desain tabel CSS.
<img src="lab10_php_oop/images/tampilan3.png" width="700">

### 4. Tambah Data Barang
Form tambah data yang menggunakan class `Form`. Data yang diinput akan diproses oleh method `insert()` pada class `Database`.
<img src="lab10_php_oop/images/tampilan4.png" width="700">

### 5. Ubah Data Barang
Saat tombol **Ubah** diklik, sistem mengambil data lama menggunakan method `get()` dan menampilkannya kembali di form untuk diedit.
<img src="lab10_php_oop/images/tampilan5.png" width="700">
