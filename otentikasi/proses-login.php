<?php

session_start();

require_once "../config.php";

if (isset($_POST['login'])){
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    $cekUser = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username = '$username'");

    if (mysqli_num_rows($cekUser) === 1) {
        $row = mysqli_fetch_assoc($cekUser);
        if (password_verify($password, $row['password'])){
            //session
            $_SESSION['ssLoginRM']= true;
            $_SESSION['ssUserRM']= $username;
            
            header("location: ../index.php");
            exit();
        } else {
            // Jika password salah
            echo "<script>
                alert('Login gagal, password salah!');
                document.location.href = 'index.php';
            </script>";
        }
    } else {
        // Jika username tidak ditemukan
        echo "<script>
                alert('Login gagal, username tidak terdaftar!');
                document.location.href = 'index.php';
            </script>";
    }
}

?>