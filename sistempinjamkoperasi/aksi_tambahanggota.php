<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "koperasi1");

// Periksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Periksa apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Ambil data dari form
    $no_anggota = mysqli_real_escape_string($conn, $_POST['no_anggota']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $status_hubungan = mysqli_real_escape_string($conn, $_POST['status_hubungan']);
    $nama_pasangan = mysqli_real_escape_string($conn, $_POST['nama_pasangan']);
    $nama_ahli_waris = mysqli_real_escape_string($conn, $_POST['nama_ahli_waris']);
    $alamat_ktp = mysqli_real_escape_string($conn, $_POST['alamat_ktp']);
    $alamat_saat_ini = mysqli_real_escape_string($conn, $_POST['alamat_saat_ini']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $hp = mysqli_real_escape_string($conn, $_POST['hp']);
    $nama_perusahaan = mysqli_real_escape_string($conn, $_POST['nama_perusahaan']);
    $tanggal_gabung = mysqli_real_escape_string($conn, $_POST['tanggal_gabung']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);

    // Data untuk simpanan
    $simpanan_pokok = mysqli_real_escape_string($conn, $_POST['simpanan_pokok']);
    $simpanan_wajib = mysqli_real_escape_string($conn, $_POST['simpanan_wajib']);
    $simpanan_sukarela = mysqli_real_escape_string($conn, $_POST['simpanan_sukarela']);

    // Query untuk menambahkan data ke tabel anggota
    $sql_anggota = "INSERT INTO anggota (no_anggota, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, status_hubungan, nama_pasangan, nama_ahli_waris, alamat_ktp, alamat_saat_ini, telepon, hp, nama_perusahaan, tanggal_gabung, jabatan)
    VALUES ('$no_anggota', '$nama', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$status_hubungan', '$nama_pasangan', '$nama_ahli_waris', '$alamat_ktp', '$alamat_saat_ini', '$telepon', '$hp', '$nama_perusahaan', '$tanggal_gabung', '$jabatan')";

    if (mysqli_query($conn, $sql_anggota)) {
        // Jika berhasil menambahkan anggota, tambahkan data ke tabel simpanan
        $sql_simpanan = "INSERT INTO simpanan ( simpanan_pokok, simpanan_wajib, simpanan_sukarela) 
        VALUES ( '$simpanan_pokok', '$simpanan_wajib', '$simpanan_sukarela')";

        if (mysqli_query($conn, $sql_simpanan)) {
            // Jika berhasil, redirect kembali ke halaman anggota
            header("Location: anggota.php?success=1");
            exit();
        } else {
            echo "Error Simpanan: " . mysqli_error($conn);
        }
    } else {
        echo "Error Anggota: " . mysqli_error($conn);
    }
}

// Tutup koneksi
mysqli_close($conn);
