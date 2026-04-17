<?php
session_start();
include 'db.php';

// Mengecek apakah form telah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mengambil data dari form
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $hp = mysqli_real_escape_string($conn, $_POST['hp']);
    $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tgl_lahir = mysqli_real_escape_string($conn, $_POST['tgl_lahir']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // Menangani upload foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $foto = $_FILES['foto'];
        $foto_name = time() . '_' . basename($foto['name']);
        $foto_tmp_name = $foto['tmp_name'];
        $foto_upload_dir = 'img/'; // Pastikan folder ini sudah ada
        $foto_upload_path = $foto_upload_dir . $foto_name;

        // Validasi tipe file gambar
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($foto['type'], $allowed_types)) {
            // Memindahkan file ke folder yang dituju
            if (move_uploaded_file($foto_tmp_name, $foto_upload_path)) {
                // Query untuk menambahkan pegawai baru ke database
                $query = "INSERT INTO pegawai (nama, jenis_kelamin, jabatan, email, hp, tempat_lahir, tgl_lahir, alamat, foto) 
                          VALUES ('$nama', '$jenis_kelamin', '$jabatan', '$email', '$hp', '$tempat_lahir', '$tgl_lahir', '$alamat', '$foto_name')";
                if (mysqli_query($conn, $query)) {
                    // Redirect setelah berhasil menambahkan data
                    header("Location: pegawai.php");
                    exit();
                } else {
                    echo "Error: " . mysqli_error($conn);
                }
            } else {
                echo "Gagal mengunggah file gambar.";
            }
        } else {
            echo "Tipe file tidak valid. Hanya file gambar yang diperbolehkan.";
        }
    } else {
        // Jika tidak ada foto yang diupload, simpan dengan nilai NULL
        $query = "INSERT INTO pegawai (nama, jenis_kelamin, jabatan, email, hp, tempat_lahir, tgl_lahir, alamat) 
                  VALUES ('$nama', '$jenis_kelamin', '$jabatan', '$email', '$hp', '$tempat_lahir', '$tgl_lahir', '$alamat')";
        if (mysqli_query($conn, $query)) {
            // Redirect setelah berhasil menambahkan data
            header("Location: pegawai.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
