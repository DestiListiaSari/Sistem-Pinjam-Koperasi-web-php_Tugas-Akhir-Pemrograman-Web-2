<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $jabatan = $_POST['jabatan'];
    $email = $_POST['email'];
    $foto = $_FILES['foto']['name'];

    if ($foto != '') {
        // Menghapus foto lama jika ada dan mengganti dengan foto baru
        $query = "SELECT foto FROM pegawai WHERE id = $id";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        if ($row['foto'] != '') {
            unlink('img/' . $row['foto']);
        }

        // Meng-upload foto baru
        move_uploaded_file($_FILES['foto']['tmp_name'], 'img/' . $foto);
        $query = "UPDATE pegawai SET nama='$nama', jenis_kelamin='$jenis_kelamin', jabatan='$jabatan', email='$email', foto='$foto' WHERE id=$id";
    } else {
        $query = "UPDATE pegawai SET nama='$nama', jenis_kelamin='$jenis_kelamin', jabatan='$jabatan', email='$email' WHERE id=$id";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: pegawai.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
