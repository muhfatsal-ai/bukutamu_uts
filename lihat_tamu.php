<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Aplikasi Buku Tamu</title>
<meta name="viewport" content="width=device-width, height=device-height, initialscale=1, maximum-scale=1" />
<link rel="stylesheet" type="text/css" href="jquery.mobile-1.3.2/jquery.mobile1.3.2.min.css" />
<script src="jquery/jquery-1.8.3.min.js"></script>
<script src="jquery.mobile-1.3.2/jquery.mobile-1.3.2.min.js"></script>
</head>
<style>
    body{
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 20px;
    }

    h1{
        text-align: center;
        color: #2c3e50;
        margin-bottom: 30px;
    }

    .card{
        background: white;
        width: 70%;
        margin: 20px auto;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .card h3{
        margin-top: 0;
        color: #3498db;
    }

    .data{
        margin: 10px 0;
        font-size: 16px;
    }

    .label{
        font-weight: bold;
        color: #34495e;
        display: inline-block;
        width: 100px;
    }

    footer{
        text-align: center;
        margin-top: 40px;
        color: #7f8c8d;
        font-size: 14px;
    }

    .btn{
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 8px;
    }

    .btn:hover{
        background: #2980b9;
    }
</style>
<body>
<<h1>Daftar Buku Tamu</h1>

<?php
include('koneksi.php');

$query = mysqli_query($koneksi, "SELECT * FROM buku_tamu");

while($ambil_data = mysqli_fetch_array($query)){
?>

<div class="card">
    <h3><?php echo $ambil_data['Nama']; ?></h3>

    <div class="data">
        <span class="label">Alamat :</span>
        <?php echo $ambil_data['Alamat']; ?>
    </div>

    <div class="data">
        <span class="label">Email :</span>
        <?php echo $ambil_data['Email']; ?>
    </div>

    <div class="data">
        <span class="label">Komentar :</span>
        <?php echo $ambil_data['Komentar']; ?>
    </div>
</div>

<?php } ?>

<div style="text-align:center;">
    <a href="buku_tamu.php" class="btn">Isi Buku Tamu</a>
</div>

<footer>
    © 2026 Buku Tamu Digital
</footer>
</html>