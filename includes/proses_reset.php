<?php
include 'koneksi.php';

$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);


$cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($cek) > 0){

    mysqli_query($conn, "UPDATE users SET PASSWORD='$password' WHERE email='$email'");

    echo "<script>alert('Password berhasil direset'); window.location='../login.php';</script>";

} else {
    echo "<script>alert('Email tidak ditemukan'); window.history.back();</script>";
}
?>