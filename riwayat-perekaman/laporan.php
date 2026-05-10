<?php
session_start();
if(!isset($_SESSION['ssLoginRM'])){
    header("location: ../otentikasi/index.php");
    exit();
}

require_once "../config.php";

// 1. Pastikan jalur vendor ini BENAR (sesuaikan posisi foldernya)
require '../vendor/autoload.php';

use Dompdf\Dompdf;
$dompdf = new Dompdf();

// 2. Ambil ID dari URL
$id = $_GET['id'];

// 3. Ambil data pasien spesifik berdasarkan ID
$queryPasien = mysqli_query($koneksi, "SELECT * FROM tbl_pasien WHERE id = '$id'");
$pasien = mysqli_fetch_assoc($queryPasien);

// Jika data tidak ditemukan, hentikan proses biar nggak error
if (!$pasien) {
    echo "Data pasien tidak ditemukan!";
    exit();
}

$gender = ($pasien['gender'] == 'P') ? 'Pria' : 'Wanita';

$content = '
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Rekam Medis</title>
    <style>
        /* Mengubah font agar terlihat lebih rapi mirip di video */
        body { font-family: "Times New Roman", Times, serif; font-size: 14px; }
        .head { text-align: center; margin-bottom: 30px; }
        
        /* Pengaturan tabel bagian atas (Biodata) */
        .biodata-table { width: 100%; margin-bottom: 10px; }
        .biodata-table td { padding-bottom: 8px; vertical-align: top; }
        .label { width: 110px; font-weight: bold; }
        
        /* Pengaturan tabel bagian bawah (Riwayat) */
        .records-table { width: 100%; border-collapse: collapse; }
        .records-table th { text-align: left; padding: 3px 10px; }
        .records-table td { padding: 10px 5px; vertical-align: top; }
        
        /* Garis pembatas tebal warna hitam */
        .garis-tebal { border: 0; border-top: 2.5px solid black; margin: 0; }
    </style>
</head>
<body>
    <h2 class="head">LAPORAN REKAM MEDIS PASIEN</h2>
    
    <table class="biodata-table">
        <tr>
            <td class="label">Nama Pasien</td>
            <td style="width: 320px;">: '.$pasien['nama'].'</td>
            <td class="label" style="width: 100px;">Jenis Kelamin</td>
            <td>: '.$gender.'</td>
        </tr>
        <tr>
            <td class="label">Umur</td>
            <td>: '.htgUmur($pasien['tgl_lahir']).'</td>
            <td class="label">Telpon</td>  
            <td>: '.$pasien['telpon'].'</td>
        </tr>
        <tr>
            <td class="label">Alamat</td>
            <td colspan="3">: '.$pasien['alamat'].'</td>
        </tr>
    </table>

    <table class="records-table">
        <thead>
            <tr>
                <td colspan="5"><hr class="garis-tebal"></td>
            </tr>
            <tr>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 25%;">Keluhan</th> 
                <th style="width: 20%;">Diagnosa</th>
                <th style="width: 25%;">Obat</th>
                <th style="width: 15%;">Dokter</th>
            </tr>
            <tr>
                <td colspan="5"><hr class="garis-tebal"></td>
            </tr>
        </thead>
        <tbody>';
        
        $sqlrm = "SELECT * FROM tbl_rekammedis INNER JOIN tbl_user ON tbl_rekammedis.id_dokter = tbl_user.userid WHERE id_pasien = '$id'";
        $queryrm = mysqli_query($koneksi, $sqlrm);
        
        while ($rm = mysqli_fetch_assoc($queryrm)){
            $content .= '
            <tr>
                <td>'. in_date($rm['tgl_rm']) .'</td>
                <td>'. $rm['keluhan'] .'</td>
                <td>'. $rm['diagnosa'] .'</td>
                <td>'. $rm['obat'] .'</td>
                <td>'. $rm['fullname'] .'</td>
            </tr>';
        }
        
        $content .= '
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5"><hr class="garis-tebal"></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>';

$dompdf->loadHtml($content);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Laporan_'.$pasien['nama'].'.pdf', array('Attachment' => false));