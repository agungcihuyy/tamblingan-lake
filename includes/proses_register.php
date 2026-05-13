<?php
include 'koneksi.php';

$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);


$namaFile = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp, "assets/foto/" . $namaFile);


mysqli_query($conn, "INSERT INTO users (username,email,PASSWORD,foto)
VALUES ('$username','$email','$password','$namaFile')");

echo "<script>alert('Register berhasil!'); window.location='../login.php';</script>";
?>