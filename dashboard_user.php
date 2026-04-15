<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') { header("Location: login.php"); exit; }

$keyword = "";
if (isset($_POST['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_POST['keyword']);
    $query = mysqli_query($koneksi, "SELECT * FROM alumni WHERE nama LIKE '%$keyword%' ORDER BY id_alumni DESC");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM alumni ORDER BY id_alumni DESC");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; margin: 0; background: #f0f4f8; padding-bottom: 70px; }
        .nav { background: #1e3a8a; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .container { padding: 40px; }
        .search-box input { padding: 10px; border-radius: 8px; border: 1px solid #ddd; width: 200px; }
        .btn-cari { background: #3b82f6; color: white; border: none; padding: 10px 15px; border-radius: 8px; cursor: pointer; }
        .btn-tambah { background: #10b981; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #1e40af; color: white; }
        .btn-update { background: #10b981; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: 600; }
        .footer { position: fixed; bottom: 0; width: 100%; background: white; text-align: center; padding: 15px; border-top: 2px solid #1e3a8a; font-weight: 600; }
    </style>
</head>
<body>
    <div class="nav">
        <div style="background: #10b981; padding: 5px 15px; border-radius: 5px;">User</div>
        <h3>Daftar Alumni</h3>
        <a href="logout.php" style="color: white; text-decoration: none;">Logout</a>
    </div>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <a href="tambah.php" class="btn-tambah">+ Tambah Alumni</a>
            <form method="POST" class="search-box">
                <input type="text" name="keyword" placeholder="Cari nama..." value="<?= htmlspecialchars($keyword) ?>">
                <button type="submit" name="cari" class="btn-cari">Cari</button>
            </form>
        </div>
        <table>
            <tr><th>No</th><th>Nama</th><th>Angkatan</th><th>Jurusan</th><th>Aksi</th></tr>
            <?php $no=1; while($r = mysqli_fetch_assoc($query)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($r['nama']) ?></td>
                <td><?= $r['angkatan'] ?></td>
                <td><?= $r['jurusan'] ?></td>
                <td><a href="edit.php?id=<?= $r['id_alumni']; ?>" class="btn-update">Update</a></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <div class="footer">Zean Tristyan</div>
</body>
</html>