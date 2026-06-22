<?php

include('koneksi.php');

$Nama     = $_POST['Nama'];
$Alamat   = $_POST['Alamat'];
$Email    = $_POST['Email'];
$Komentar = $_POST['Komentar'];

$query_simpan = "INSERT INTO buku_tamu
(Nama, Alamat, Email, Komentar)
VALUES
('$Nama', '$Alamat', '$Email', '$Komentar')";

$simpan = mysqli_query($koneksi, $query_simpan);

if ($simpan) {
    header("Location: lihat_tamu.php");
    exit;
} else {
    die("Gagal menyimpan data: " . mysqli_error($koneksi));
}

?>