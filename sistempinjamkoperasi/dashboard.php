<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Dashboard Koperasi</title>
</head>

<body>
    <div class="sidebar">
        <h2>KOPERASI</h2>
        <ul>
            <li class="active">
                <a href="dashboard.php">
                    <i class="fas fa-home"></i> Beranda
                </a>
            </li>
            <li>
                <a href="pegawai.php">
                    <i class="fas fa-users"></i> Pegawai
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fas fa-user-friends"></i> Anggota
                </a>
            </li>
            <li>
                <a href="simpanan.php">
                    <i class="fas fa-piggy-bank"></i> Simpanan
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fas fa-hand-holding-usd"></i> Pinjaman
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fas fa-money-check-alt"></i> Angsuran
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fas fa-file-alt"></i> Laporan
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fas fa-cog"></i> Setting
                </a>
            </li>
        </ul>
        <div class="logout">
            <a href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

    </div>

    <div class="content">
        <div class="header">
            <h1>Selamat Datang</h1>
            <p>Selamat datang di sistem Koperasi Simpan Pinjam</p>
        </div>
        <div class="copyright">
            &copy; 2025 Koperasi Simpan Pinjam
        </div>
    </div>
</body>

</html>