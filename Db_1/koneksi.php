<?php
$koneksi = mysqli_connect("localhost", "root", "", "cihuy");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
