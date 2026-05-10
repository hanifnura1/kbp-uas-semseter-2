<?php

session_start();

if(!isset($_SESSION['ssLoginRM'])){
    header("location: ../otentikasi/index.php");
    exit();
}

require_once "../config.php";

$title = "Pasien - Rekam Medis";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

if($dataUser['jabatan'] == 3){
    echo "<script>
    alert('Halaman tidak ditemukan..');
    window.location = '../index.php';
    </script>";
    exit();
}

?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Data Pasien</h1>
        <div class="btn-toolbar mb-2 mb-md-0">  
        </div>
    </div>
    <a href="<?= $main_url ?>pasien/tambah-pasien.php" class="btn btn-outline-secondary btn-sm mb-3" title="tambah pasien baru"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
    </svg>Pasien Baru</a>
    
    <table class="table table-responsive table-hover" id="myTable">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pasien</th>
                <th>Nama</th>
                <th>Tgl Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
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
                <td><?= in_date($pasien['tgl_lahir'])?></td>
                <td>
                    <?php
                        if($pasien['gender'] == 'P'){
                            echo "Pria";
                        }else{
                            echo "Wanita";
                        }
                    ?>
                </td>
                <td><?= $pasien['telpon']?></td>
                <td><?= $pasien['alamat']?></td>
                <td>
                    <a href="edit-pasien.php?id=<?= $pasien['id']?>" class="btn btn-sm btn-outline-warning" title="edit pasien">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                            <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/>
                        </svg>
                    </a>
                    <a href="proses-pasien.php?id=<?= $pasien['id']?>&aksi=hapus-pasien" onclick="return confirm('Anda yakin mau menghapus pasien ini?')" class="btn btn-sm btn-outline-danger" title="hapus pasien">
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



<?php
require "../template/footer.php";
?>