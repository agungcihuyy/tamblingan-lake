<?php
include 'koneksi.php';

$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

mysqli_query($conn, "UPDATE users SET PASSWORD='$password' WHERE email='$email'");

echo "<script>alert('Password berhasil diubah'); window.location='login.php';</script>";
?>