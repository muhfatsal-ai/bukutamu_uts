<?php

$koneksi = mysqli_connect("localhost", "root", "", "latihan");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>