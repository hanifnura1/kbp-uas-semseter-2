<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<?php


session_start();

if(!isset($_SESSION['ssLoginRM'])){
    header("location: ../otentikasi/index.php");
    exit();
}


require_once "../config.php";

$title = "Tambah Data - Rekam Medis";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

//fungsi penomoran otomatis
// RM-001-060526

$today = date('dmy');
$queryNo = mysqli_query($koneksi, "SELECT max(no_rm) as maxno FROM tbl_rekammedis WHERE right(no_rm, 6) = '$today'");
$dataNo = mysqli_fetch_assoc($queryNo);
$noRM = $dataNo['maxno'];

if ($noRM == null) {
    $noUrut = 0;
} else {
    $noUrut = (int) substr($noRM, 3, 3);
}

$noUrut++;

$noRM = 'RM-' . sprintf("%03s", $noUrut) . '-' . date('dmy');

if (isset($_GET['msg'])){
    $msg = $_GET['msg'];
}else{
    $msg = '';
}

$alert = "";
if ($msg == 'added'){
    $alert = '<div class="alert alert-success alert-dismissible fade show d-flex align-items-center added" role="alert">
  <i class="bi bi-bag-check-fill me-2"></i>
  <div>
    <strong>Tambah data rekam medis berhasil..</strong>
  </div>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
}


?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Tambah Data Perekaman</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
        <a href="<?= $main_url ?>rekammedis" class="text-decoration-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
            </svg> Kembali</a>
        </div>
    </div>
    
    <form action="proses-data.php" method="post">
        <div class="row">
            <?php if ($msg !== ''){
                echo $alert;
            } ?>
            <div class="col-lg-6 pe-4">
                <div class="from-group mb-3">
                    <label for="no" class="form-label">No Rekam Medis</label>
                    <input type="text" name="no_rm" class="form-control" id="no_rm" value=<?= $noRM ?> required>
                </div>
                <div class="from-group mb-3">
                    <label for="tgl" class="form-label">No Perekaman</label>
                    <input type="date" name="tgl" class="form-control" id="tgl" value="<?= date('Y-m-d')?>">
                </div>
                <div class="from-group mb-3">
                    <label for="pasien" class="form-label">Pasien</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="pasien_id" name="id" placeholder="ID Pasien" readonly>
                        <button class="btn btn-outline-secondary" type="button" id="cari" data-bs-toggle="modal" data-bs-target="#modalPasien"><i class="bi bi-search align-top"></i></button>
                    </div>
                    <input type="text" id="namaPasien" class="form-control border-0 border-bottom mb-3" placeholder="nama pasien" readonly>
                    <textarea name="" id="alamatPasien" class="form-control border-0 border-bottom" placeholder="alamat pasien" rows="1" readonly></textarea>
                </div>
                <div class="from-group mb-3">
                    <label for="keluhan" class="form-label">Keluhan</label>
                    <textarea name="keluhan" id="keluhan" class="form-control" placeholder="keluhan pasien tentang penyakitnya"></textarea>
                </div>

                
                
            </div>
            <div class="col-lg-6 border-start pas-4">
                <div class="from-group mb-3">
                    <label for="dokter" class="form-label">Dokter</label>
                    <select name="dokter" id="dokter" class="form-select" required>
                        <option value="">-- Pilih Dokter --</option>
                        <?php
                        $queryDokter = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE jabatan = 3");
                        while ($data = mysqli_fetch_assoc($queryDokter)) {?>
                            <option value="<?= $data['userid']?>"><?= $data['fullname']?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="from-group mb-3">
                    <label for="diagnosa" class="form-label">Diagnosa</label>
                    <textarea name="diagnosa" id="diagnosa" class="form-control" placeholder="hasil diagnosa dokter" ></textarea>
                </div>
                <div class="from-group mb-3">
                    <label for="obat" class="form-label">Obat (Pisahkan dengan koma)</label>
                    <input type="text" name="obat" class="form-control" id="tokenfield" />
                </div>

                <button type="reset" class="btn btn-outline-danger btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg me-1" viewBox="0 0 16 16">
                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                    </svg>
                    Reset
                </button>
                <button type="submit" name="simpan" class="btn btn-outline-primary btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-floppy me-1" viewBox="0 0 16 16">
                        <path d="M11 2H9v3h2z"/>
                        <path d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z"/>
                    </svg>
                    Simpan
                </button>

            </div>
        </div>
    </form>



    <!-- modal -->
    <div class="modal fade" id="modalPasien" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">     
                <div class="modal-body">
                    <h3>Cari Pasien</h3>
                    <table class="table table-responsive table-hover" id="myTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Pasien</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Pilih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no           =1;
                            $queryPasien  = mysqli_query($koneksi, "SELECT * FROM tbl_pasien");
                            while ($pasien = mysqli_fetch_assoc($queryPasien)) {?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $pasien['id'] ?></td>
                                    <td><?= $pasien['nama'] ?></td>
                                    <td><?= $pasien['alamat'] ?></td>
                                    <td>
                                        <button type="button" title="pilih pasien" id="cekPasien" data-id="<?= $pasien['id'] ?>" data-namapasien="<?= $pasien['nama'] ?>" data-address="<?= $pasien['alamat'] ?>" class="btn btn-sm btn-outline-primary cekPasien"><i class="bi bi-check-lg align-top"></i></button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>       
            </div>
        </div>
    </div>
</main>

<!-- tokenField js -->
 <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tokenfield/0.12.0/bootstrap-tokenfield.js"></script>


<script>
    $(document).ready(function() {
        $(document).on('click', '.cekPasien', function(){
            let pasienID = $(this).data('id');
            let pasienName = $(this).data('namapasien');
            let pasienAddress = $(this).data('address');
            $('#pasien_id').val(pasienID);
            $('#namaPasien').val(pasienName);
            $('#alamatPasien').val(pasienAddress);

            $('#modalPasien').modal('hide');     
        })

        <?php
        $queryObat = mysqli_query($koneksi, "SELECT * FROM tbl_obat");
        while ($data = mysqli_fetch_assoc($queryObat)) {
            $nmObat[] = $data['nama'];
        }
        ?>
        $('#tokenfield').tokenfield({
            autocomplete: {
                source: [<?php echo '"' . implode('","', $nmObat) . '"'?>],
                delay: 100
            },
            showAutocompleteOnFocus: true
        })

    })
</script>

<?php
require "../template/footer.php";

?>