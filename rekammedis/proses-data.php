<?php

session_start();

if(!isset($_SESSION['ssLoginRM'])){
    header("location: ../otentikasi/index.php");
    exit();
}

require_once "../config.php";
require_once "../classes/RekamMedis.php";

$rmObj = new RekamMedis($koneksi);

// TAMBAH DATA REKAM MEDIS
if(isset($_POST['simpan'])){

    if(empty($_POST['dokter'])) {
        echo "<script>
                alert('GAGAL: Kamu belum memilih nama Dokter!');
                window.location.href = 'tambah-data.php';
              </script>";
        return;
    }

    $rmObj->setNoRm($_POST['no_rm']);
    $rmObj->setTglRm($_POST['tgl']);
    $rmObj->setIdPasien($_POST['id']);
    $rmObj->setKeluhan($_POST['keluhan']);
    $rmObj->setIdDokter($_POST['dokter']);
    $rmObj->setDiagnosa($_POST['diagnosa']);
    $rmObj->setObat($_POST['obat']);

    $rmObj->simpan();

    header('location: tambah-data.php?msg=added');
    return;
}

// HAPUS DATA REKAM MEDIS
if(isset($_GET['aksi']) && $_GET['aksi'] == 'hapus-data'){
    $id = $_GET['id'];

    $rmObj->delete($id);

    header('location: index.php?msg=deleted');
    return;
}

// UPDATE DATA REKAM MEDIS
if(isset($_POST['update'])){
    $rmObj->setNoRm($_POST['no_rm']);
    $rmObj->setTglRm($_POST['tgl']);
    $rmObj->setIdPasien($_POST['id']);
    $rmObj->setKeluhan($_POST['keluhan']);
    $rmObj->setIdDokter($_POST['dokter']);
    $rmObj->setDiagnosa($_POST['diagnosa']);
    $rmObj->setObat($_POST['obat']);

    $rmObj->update();

    header('location: index.php?msg=updated');
    return;
}
