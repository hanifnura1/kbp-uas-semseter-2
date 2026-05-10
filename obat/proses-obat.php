<?php

session_start();

if(!isset($_SESSION['ssLoginRM'])){
    header("location: ../otentikasi/index.php");
    exit();
}

require_once "../config.php";
require_once "../classes/Obat.php";

$obatObj = new Obat($koneksi);

// TAMBAH OBAT BARU
if(isset($_POST['simpan'])){
    $obatObj->setNama($_POST['nama']);
    $obatObj->setKegunaan($_POST['kegunaan']);

    $obatObj->simpan();

    header('location: tambah-obat.php?msg=added');
    return;
}

// HAPUS OBAT
if(isset($_GET['aksi']) && $_GET['aksi'] == 'hapus-obat'){
    $id = $_GET['id'];

    $obatObj->delete($id);

    header('location: index.php?msg=deleted');
    return;
}

// UPDATE OBAT
if(isset($_POST['updated'])){
    $obatObj->setId((int)$_POST['id']);
    $obatObj->setNama($_POST['nama']);
    $obatObj->setKegunaan($_POST['kegunaan']);

    $obatObj->update();

    header('location: index.php?msg=updated');
    return;
}
