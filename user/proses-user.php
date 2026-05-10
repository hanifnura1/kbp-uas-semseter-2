<?php

session_start();

if(!isset($_SESSION['ssLoginRM'])){
    header("location: ../otentikasi/index.php");
    exit();
}

require_once "../config.php";
require_once "../classes/User.php";

$userObj = new User($koneksi);

// TAMBAH USER BARU
if(isset($_POST['simpan'])){
    $username  = trim(htmlspecialchars($_POST['username']));
    $password  = trim(htmlspecialchars($_POST['password']));
    $password2 = trim(htmlspecialchars($_POST['password2']));

    if($userObj->isUsernameTaken($username)){
        echo "<script>
        alert('username sudah terpakai, user baru gagal di registrasi !');
        window.location = 'tambah-user.php';
        </script>";
        return;
    }

    if($password !== $password2){
        echo "<script>
        alert('konfirmasi password tidak sesuai, user baru gagal di registrasi !');
        window.location = 'tambah-user.php';
        </script>";
        return;
    }

    $gambar = htmlspecialchars($_FILES['gambar']['name']);
    if($gambar != null){
        $url = 'tambah-user.php';
        $gambar = uploadGbr($url);
    } else {
        $gambar = 'user.png';
    }

    $userObj->setUsername($username);
    $userObj->setFullname($_POST['fullname']);
    $userObj->setPassword($password);
    $userObj->setJabatan((int)$_POST['jabatan']);
    $userObj->setAlamat($_POST['alamat']);
    $userObj->setGambar($gambar);

    $userObj->simpan();

    echo "<script>
        alert('user baru berhasil diregistrasi !');
        window.location = 'tambah-user.php';
        </script>";
    return;
}

// HAPUS USER
if(isset($_GET['aksi']) && $_GET['aksi'] == 'hapus-user'){
    $id  = $_GET['id'];
    $gbr = $_GET['gambar'];

    $userObj->delete($id);

    if($gbr != 'user.png'){
        unlink('../asset/gambar/' . $gbr);
    }

    echo "<script>
        alert('user berhasil dihapus!');
        window.location = 'index.php';
        </script>";
    return;
}

// UPDATE USER
if(isset($_POST['update'])){
    $id       = $_POST['id'];
    $userLama = trim(htmlspecialchars($_POST['usernameLama']));
    $username = trim(htmlspecialchars($_POST['username']));
    $gbrLama  = trim(htmlspecialchars($_POST['gbrLama']));

    if($username !== $userLama){
        if($userObj->isUsernameTaken($username)){
            echo "<script>
            alert('username sudah terpakai, data user gagal diperbarui !');
            window.location = 'index.php';
            </script>";
            return;
        }
    }

    $gambar = htmlspecialchars($_FILES['gambar']['name']);
    if($gambar != null){
        $url    = 'index.php';
        $gbrUser = uploadGbr($url);
        if($gbrLama !== 'user.png'){
            @unlink('../asset/gambar/' . $gbrLama);
        }
    } else {
        $gbrUser = $gbrLama;
    }

    $userObj->setUserid((int)$id);
    $userObj->setUsername($username);
    $userObj->setFullname($_POST['fullname']);
    $userObj->setJabatan((int)$_POST['jabatan']);
    $userObj->setAlamat($_POST['alamat']);
    $userObj->setGambar($gbrUser);

    $userObj->update();

    echo "<script>
        alert('Data user baru berhasil diperbarui !');
        window.location = 'index.php';
        </script>";
    return;
}

// GANTI PASSWORD
if(isset($_POST['ganti-password'])){
    $curPass  = trim(htmlspecialchars($_POST['oldPass']));
    $newPass  = trim(htmlspecialchars($_POST['newPass']));
    $confPass = trim(htmlspecialchars($_POST['confPass']));

    if($newPass !== $confPass){
        echo "<script>
            alert('Password gagal diperbarui, konfirmasi password tidak sama..');
            window.location = '../otentikasi/password.php';
            </script>";
        return;
    }

    $userLogin = $_SESSION['ssUserRM'];
    $dataLogin = $userObj->getByUsername($userLogin);

    if(!$userObj->verifyPassword($curPass, $dataLogin['password'])){
        echo "<script>
            alert('Password gagal diperbarui, password lama tidak cocok..');
            window.location = '../otentikasi/password.php';
            </script>";
        return;
    }

    $userObj->setUsername($userLogin);
    $userObj->gantiPassword($newPass);

    echo "<script>
        alert('Password berhasil diubah');
        window.location = '../otentikasi/password.php';
        </script>";
    return;
}
