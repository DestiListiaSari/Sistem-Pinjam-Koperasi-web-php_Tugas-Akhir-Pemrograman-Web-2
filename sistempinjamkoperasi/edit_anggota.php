<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "koperasi1");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$id = $_GET['id'];
$query = "SELECT * FROM anggota WHERE id_anggota = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $telepon = $_POST['telepon'];
    $hp = $_POST['hp'];

    $update = "UPDATE anggota SET 
                nama = '$nama', 
                jenis_kelamin = '$jenis_kelamin',
                tempat_lahir = '$tempat_lahir', 
                tanggal_lahir = '$tanggal_lahir', 
                telepon = '$telepon', 
                hp = '$hp' 
              WHERE id_anggota = '$id'";
    if (mysqli_query($conn, $update)) {
        header("Location: anggota.php");
        exit;
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
</head>

<body>
    <h1>Edit Anggota</h1>
    <form method="POST">
        <label>Nama:</label>
        <input type="text" name="nama" value="<?= $data['nama'] ?>" required><br>

        <label>Jenis Kelamin:</label>
        <select name="jenis_kelamin" required>
            <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
            <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
        </select><br>

        <label>Tempat Lahir:</label>
        <input type="text" name="tempat_lahir" value="<?= $data['tempat_lahir'] ?>" required><br>

        <label>Tanggal Lahir:</label>
        <input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir'] ?>" required><br>

        <label>Telepon:</label>
        <input type="text" name="telepon" value="<?= $data['telepon'] ?>" required><br>

        <label>HP:</label>
        <input type="text" name="hp" value="<?= $data['hp'] ?>" required><br>

        <button type="submit">Simpan</button>
    </form>
</body>

</html>