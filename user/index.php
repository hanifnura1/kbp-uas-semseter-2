<?php

session_start();

if(!isset($_SESSION['ssLoginRM'])){
    header("location: ../otentikasi/index.php");
    exit();
}

require_once "../config.php";

$title = "User - Rekam Medis";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

if($dataUser['jabatan'] != 1){
    echo "<script>
    alert('Halaman tidak ditemukan..');
    window.location = '../index.php';
    </script>";
    exit();
}

?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Data User</h1>
        <div class="btn-toolbar mb-2 mb-md-0">  
        </div>
    </div>
    <a href="<?= $main_url ?>user/tambah-user.php" class="btn btn-outline-secondary btn-sm mb-3" title="tambah user baru"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
    </svg>User Baru</a>
    
    <table class="table table-responsive table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Jabatan</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $queryUser = mysqli_query($koneksi, "SELECT * FROM tbl_user");
            while ($user = mysqli_fetch_assoc($queryUser)){
                $jabatan = $user['jabatan'];
            
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td class="col-1"><img src="../asset/gambar/<?= $user ['gambar']?>" alt="user" class="img-thumbnail rounded-circle img-fluid"></td>
                <td><?= $user['username']?></td>
                <td><?= $user['fullname']?></td>
                <td>
                    <?php
                        if($jabatan == 1){
                            echo 'Administrator';
                        }else if($jabatan == 2){
                            echo 'Petugas';
                        }else{
                            echo 'Dokter';
                        }
                    ?>
                </td>
                <td><?= $user['alamat']?></td>
                <td>
                    <a href="edit-user.php?id=<?= $user['userid']?>&gambar=<?= $user['gambar'] ?>" class="btn btn-sm btn-outline-warning" title="edit user">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                            <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/>
                        </svg>
                    </a>
                    <a href="proses-user.php?id=<?= $user['userid']?>&gambar=<?= $user['gambar'] ?>&aksi=hapus-user" onclick="return confirm('Anda yakin mau menghapus user ini?')" class="btn btn-sm btn-outline-danger" title="hapus user">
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