<?php

session_start();

if(!isset($_SESSION['ssLoginRM'])){
    header("location: ../otentikasi/index.php");
    exit();
}

require_once "../config.php";
require_once "../classes/Pasien.php";

$pasienObj = new Pasien($koneksi);

if($dataUser['jabatan'] == 3){
    echo "<script>
    alert('Halaman tidak ditemukan..');
    window.location = '../index.php';
    </script>";
    exit();
}

// TAMBAH PASIEN BARU
if(isset($_POST['simpan'])){
    $pasienObj->setNama($_POST['nama']);
    $pasienObj->setTglLahir($_POST['tgl_lahir']);
    $pasienObj->setGender($_POST['gender']);
    $pasienObj->setTelpon($_POST['telpon']);
    $pasienObj->setAlamat($_POST['alamat']);

    $pasienObj->simpan();

    echo "<script>
        alert('Pasien baru berhasil diregistrasi !');
        window.location = 'tambah-pasien.php';
        </script>";
    return;
}

// HAPUS PASIEN
if(isset($_GET['aksi']) && $_GET['aksi'] == 'hapus-pasien'){
    $id = $_GET['id'];

    // Hapus rekam medis pasien ini dulu
    mysqli_query($koneksi, "DELETE FROM tbl_rekammedis WHERE id_pasien = '$id'");

    // Baru hapus pasiennya
    $pasienObj->delete($id);

    echo "<script>
        alert('Pasien berhasil dihapus!');
        window.location = 'index.php';
        </script>";
    return;
}

// UPDATE PASIEN
if(isset($_POST['update'])){
    $pasienObj->setId($_POST['id']);
    $pasienObj->setNama($_POST['nama']);
    $pasienObj->setTglLahir($_POST['tgl_lahir']);
    $pasienObj->setGender($_POST['gender']);
    $pasienObj->setTelpon($_POST['telpon']);
    $pasienObj->setAlamat($_POST['alamat']);

    $pasienObj->update();

    echo "<script>
        alert('Data Pasien berhasil diperbarui !');
        window.location = 'index.php';
        </script>";
    return;
}
