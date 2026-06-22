<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Aplikasi Buku Tamu</title>
<meta name="viewport" content="width=device-width, height=device-height, initial-scale=1, maximum-scale=1" />
<link rel="stylesheet" type="text/css" href="jquery.mobile-1.3.2/jquery.mobile-1.3.2.min.css" />
<script src="jquery/jquery.min.js"></script>
<script src="jquery.mobile-1.3.2/jquery.mobile-1.3.2.min.js"></script>
</head>
<style>
   body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:url('images/perpus.jpg') center/cover no-repeat;
    min-height:100vh;
}

.overlay{
    background:rgba(0,0,0,0.5);
    min-height:100vh;
    padding:30px;
}

/* HEADER */
.header{
    text-align:center;
    color:white;
    margin-bottom:30px;
}

.header h1{
    font-size:48px;
    margin-bottom:10px;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:center;
    gap:20px;
    margin-top:20px;
}

.navbar a{
    text-decoration:none;
    color:white;
    background:#4f46e5;
    padding:12px 25px;
    border-radius:50px;
    transition:0.3s;
}

.navbar a:hover{
    background:#3730a3;
    transform:translateY(-3px);
}

/* CARD */
.card{
    max-width:900px;
    margin:40px auto;
    background:rgba(255,255,255,0.95);
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

.card h2{
    text-align:center;
    color:#4f46e5;
    margin-bottom:10px;
    font-size:40px;
}

.card p{
    text-align:center;
    color:#666;
    margin-bottom:30px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
}

.form-group input,
.form-group textarea{
    width:100%;
    padding:15px;
    border:2px solid #ddd;
    border-radius:12px;
    font-size:16px;
}

.form-group textarea{
    height:120px;
}

.btn{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:#4f46e5;
    color:white;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
}

.btn:hover{
    background:#3730a3;
}

footer{
    text-align:center;
    color:white;
    margin-top:30px;
}
</style>
<body>
<div class="overlay">

    <div class="header">
        <h1>📚 Buku Tamu</h1>
        <p>Silakan isi buku tamu atau lihat daftar pengunjung.</p>

        <div class="navbar">
    <a href="buku_tamu.php">Isi Buku Tamu</a>
    <a href="lihat_tamu.php">Lihat Buku Tamu</a>
</div>
    </div>

    <div class="card">

        <h2>Registrasi Pengunjung</h2>
        <p>Lengkapi data berikut dengan benar.</p>

        <form action="simpan_tamu.php" method="POST">

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="Nama" placeholder="Masukkan nama Anda" required>
            </div>

            <div class="form-group">
                <label>Alamat Tinggal</label>
                <textarea name="Alamat" placeholder="Masukkan alamat lengkap"></textarea>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="Email" placeholder="nama@email.com" required>
            </div>

            <div class="form-group">
                <label>Komentar / Pesan</label>
                <textarea name="Komentar" placeholder="Tulis pesan Anda"></textarea>
            </div>

            <button class="btn" type="submit">
                Simpan Data
            </button>

        </form>

    </div>

    <footer>
        © 2025 Sistem Buku Tamu Perpustakaan
    </footer>

</div>
</body>
</html>