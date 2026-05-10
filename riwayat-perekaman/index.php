
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<?php

session_start();

if(!isset($_SESSION['ssLoginRM'])){
    header("location: ../otentikasi/index.php");
    exit();
}

require_once "../config.php";

$title = "Riwayat Perekaman - Rekam Medis";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";


?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Laporan Rekam Medis Pasien</h1>
        <div class="btn-toolbar mb-2 mb-md-0">  
        </div>
    </div>

    
    <table class="table table-responsive table-hover" id="myTable">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pasien</th>
                <th>Nama</th>   
                <th>Umur</th>     
                <th>Jenis Kelamin</th>
                <th>Telpon</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $queryPasien = mysqli_query($koneksi, "SELECT * FROM tbl_pasien");
            while ($pasien = mysqli_fetch_assoc($queryPasien)){
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $pasien['id']?></td>
                <td><?= $pasien['nama']?></td>
                <td><?= htgUmur($pasien['tgl_lahir'])?></td>
                <td>
                    <?php
                    if ($pasien['gender'] == 'P'){
                        echo 'Pria';
                    } else {
                        echo 'Wanita';
                    }
                    ?>
                </td>
                <td><?= $pasien['telpon']?></td>
                <td><?= $pasien['alamat']?></td>
                <td>
                    <a href="laporan.php?id=<?= $pasien['id']?>" class="btn btn-sm btn-outline-primary" title="Cetak PDF" target="_blank">
                        <i class="bi bi-printer"></i>
                    </a>                   
                </td>
            </tr>

            <?php } ?>

        </tbody>
    </table>
    
</main>

<script>
    window.setTimeout(function(){
        // Efek transparan pelan-pelan, lalu hapus elemennya dari layar
        $('.updated, .deleted').animate({ opacity: 0 }, 500, function() {
            $(this).remove(); 
        });
    }, 3000); // 3000 = 3 detik
</script>

<?php
require "../template/footer.php";
?>