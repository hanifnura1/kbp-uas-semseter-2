
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<?php

session_start();

if(!isset($_SESSION['ssLoginRM'])){
    header("location: ../otentikasi/index.php");
    exit();
}

require_once "../config.php";

$title = "Data - Rekam Medis";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";




// Ambil pesan dari URL
if (isset($_GET['msg'])){
    $msg = $_GET['msg'];
} else {
    $msg = '';
}

// Deklarasikan $alert kosong SATU KALI saja di sini
$alert = "";

// Jika Dihapus
if ($msg == 'deleted'){
    // Saya ubah warnanya jadi merah (alert-danger) biar pas buat hapus
    $alert = '<div class="alert alert-danger alert-dismissible fade show d-flex align-items-center deleted" role="alert">
  <i class="bi bi-trash-fill me-2"></i>
  <div>
    <strong>Hapus data rekam medis berhasil..</strong>
  </div>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
}

// Jika Diupdate
if ($msg == 'updated'){
    $alert = '<div class="alert alert-success alert-dismissible fade show d-flex align-items-center updated" role="alert">
  <i class="bi bi-bag-check-fill me-2"></i>
  <div>
    <strong>Edit data rekam medis berhasil..</strong>
  </div>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
}


?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Data Rekam Medis</h1>
        <div class="btn-toolbar mb-2 mb-md-0">  
        </div>
    </div>

    <?php
    if ($msg !== ''){
        echo $alert;
    }
    ?>

    <a href="<?= $main_url ?>rekammedis/tambah-data.php" class="btn btn-outline-secondary btn-sm mb-3" title="tambah data"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
    </svg>Data Perekaman</a>
    
    <table class="table table-responsive table-hover" id="myTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl</th>
                <th>Pasien</th>
                <th>Alamat</th>
                <th>Keluhan</th> 
                <th>Dokter</th>
                <th>Diagnosa</th>
                <th>Obat</th>
                <th>Aksi</th>     
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $sqlrm = "SELECT *, tbl_pasien.alamat AS alamatpasien FROM tbl_rekammedis INNER JOIN tbl_pasien ON tbl_rekammedis.id_pasien = tbl_pasien.id INNER JOIN tbl_user ON tbl_rekammedis.id_dokter = tbl_user.userid order by tgl_rm desc";
            $queryrm = mysqli_query($koneksi, $sqlrm);
            while ($rm = mysqli_fetch_assoc($queryrm)){
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= in_date($rm['tgl_rm'])?></td>
                <td><?= $rm['nama']?></td>
                <td><?= $rm['alamatpasien']?></td>
                <td><?= $rm['keluhan']?></td>
                <td><?= $rm['fullname']?></td>
                <td><?= $rm['diagnosa']?></td>
                <td><?= $rm['obat']?></td>

                <td>
                    <a href="edit-data.php?id=<?= $rm['no_rm']?>" class="btn btn-sm btn-outline-warning" title="edit data">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                            <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/>
                        </svg>
                    </a>
                    <a href="proses-data.php?id=<?= $rm['no_rm']?>&aksi=hapus-data" onclick="return confirm('Anda yakin mau menghapus data ini?')" class="btn btn-sm btn-outline-danger" title="hapus data">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                            <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0"/>
                        </svg>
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