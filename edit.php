<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

// Ambil ID dari URL secara aman
$id_url = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

if (empty($id_url)) {
    header("Location: dashboard_admin.php"); exit;
}

// Ambil data lama agar muncul di form
$query_lama = mysqli_query($koneksi, "SELECT * FROM alumni WHERE id_alumni = '$id_url'");
$d = mysqli_fetch_assoc($query_lama);

if (!$d) { die("Data tidak ditemukan."); }

if (isset($_POST['update'])) {
    // Ambil ID dari form hidden agar tidak salah sasaran
    $id_final = $_POST['id_asli'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
    $jurusan = $_POST['jurusan'];

    // Update hanya pada ID yang terpilih
    $sql_update = "UPDATE alumni SET nama='$nama', angkatan='$angkatan', jurusan='$jurusan' WHERE id_alumni='$id_final'";
    
    if (mysqli_query($koneksi, $sql_update)) {
        echo "<script>alert('Data Berhasil Diperbarui!'); window.location='" . ($_SESSION['role'] == 'admin' ? 'dashboard_admin.php' : 'dashboard_user.php') . "';</script>";
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Alumni</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #1e3a8a; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 15px; width: 350px; box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        h2 { text-align: center; color: #1e3a8a; }
        input, select, button { width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; border: 1px solid #ddd; box-sizing: border-box; }
        button { background: #3b82f6; color: white; border: none; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Data Alumni</h2>
        <form method="POST">
            <input type="hidden" name="id_asli" value="<?= $d['id_alumni'] ?>">
            
            <input type="text" name="nama" value="<?= $d['nama'] ?>" required>
            <input type="number" name="angkatan" value="<?= $d['angkatan'] ?>" required>
            <select name="jurusan" required>
                <option value="Rekayasa Perangkat Lunak" <?= $d['jurusan'] == 'Rekayasa Perangkat Lunak' ? 'selected' : '' ?>>RPL</option>
                <option value="Teknik Komputer Jaringan" <?= $d['jurusan'] == 'Teknik Komputer Jaringan' ? 'selected' : '' ?>>TKJ</option>
                <option value="Teknik Jaringan Akses Telekomunikasi" <?= $d['jurusan'] == 'Teknik Jaringan Akses Telekomunikasi' ? 'selected' : '' ?>>TJAT</option>
                <option value="Animasi" <?= $d['jurusan'] == 'Animasi' ? 'selected' : '' ?>>Animasi</option>
            </select>
            <button type="submit" name="update">Simpan Perubahan</button>
            <center><a href="javascript:history.back()" style="font-size:12px; color:gray; text-decoration:none;">Batal</a></center>
        </form>
    </div>
</body>
</html>