<?php
// Sesuaikan dengan nama database di phpMyAdmin kamu
$koneksi = mysqli_connect("localhost", "root", "", "db_alumni");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>