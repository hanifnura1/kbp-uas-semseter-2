<?php
/**
 * proses-pasien.php (Versi OOP)
 * 
 * Contoh cara menggunakan class Pasien untuk menggantikan kode procedural.
 * File ini bisa langsung menggantikan pasien/proses-pasien.php yang lama.
 */

session_start();

if (!isset($_SESSION['ssLoginRM'])) {
    header("location: ../otentikasi/index.php");
    exit();
}

require_once "../config.php";
require_once "../classes/Pasien.php";  // <-- load class Pasien

// Cek hak akses (bukan dokter)
if ($dataUser['jabatan'] == 3) {
    echo "<script>alert('Halaman tidak ditemukan..'); window.location = '../index.php';</script>";
    exit();
}

// Buat OBJECT dari class Pasien
// Ini adalah instansiasi: $pasienObj adalah object, Pasien adalah class-nya
$pasienObj = new Pasien($koneksi);

// ============================================================
// TAMBAH PASIEN BARU
// ============================================================
if (isset($_POST['simpan'])) {

    // Isi property via setter (encapsulation)
    $pasienObj->setNama($_POST['nama']);
    $pasienObj->setTglLahir($_POST['tgl_lahir']);
    $pasienObj->setGender($_POST['gender']);
    $pasienObj->setTelpon($_POST['telpon']);
    $pasienObj->setAlamat($_POST['alamat']);

    // Panggil method simpan()
    if ($pasienObj->simpan()) {
        echo "<script>
            alert('Pasien baru berhasil diregistrasi !');
            window.location = 'tambah-pasien.php';
        </script>";
    }
    return;
}

// ============================================================
// HAPUS PASIEN
// ============================================================
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus-pasien') {
    $id = $_GET['id'];

    // Panggil method delete() dari class Pasien
    if ($pasienObj->delete($id)) {
        echo "<script>
            alert('Pasien berhasil dihapus!');
            window.location = 'index.php';
        </script>";
    }
    return;
}

// ============================================================
// UPDATE PASIEN
// ============================================================
if (isset($_POST['update'])) {

    // Set semua property via setter
    $pasienObj->setId($_POST['id']);
    $pasienObj->setNama($_POST['nama']);
    $pasienObj->setTglLahir($_POST['tgl_lahir']);
    $pasienObj->setGender($_POST['gender']);
    $pasienObj->setTelpon($_POST['telpon']);
    $pasienObj->setAlamat($_POST['alamat']);

    // Panggil method update()
    if ($pasienObj->update()) {
        echo "<script>
            alert('Data Pasien berhasil diperbarui !');
            window.location = 'index.php';
        </script>";
    }
    return;
}
