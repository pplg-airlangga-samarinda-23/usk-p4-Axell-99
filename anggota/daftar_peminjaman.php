<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit;
}

include __DIR__ . '/../koneksi.php';

// Cek koneksi
if (!isset($koneksi) || $koneksi === null) {
    die("Error: Koneksi database gagal!");
}

// Ambil data peminjaman dengan join tabel buku saja
$query = "SELECT peminjaman.*, buku.judul, buku.pengarang
          FROM peminjaman 
          JOIN buku ON peminjaman.id_buku = buku.id 
          ORDER BY peminjaman.id DESC";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Error query: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Peminjaman</title>
</head>
<body>
    <h1>Daftar Peminjaman Buku</h1>
    <p>Login sebagai: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> | <a href="../logout.php">Logout</a></p>
    
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>ID User</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Aksi</th>
        </tr>
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) { 
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['judul']); ?></td>
            <td><?php echo htmlspecialchars($row['pengarang']); ?></td>
            <td><?php echo htmlspecialchars($row['id_user']); ?></td>
            <td><?php echo date('d-m-Y', strtotime($row['tgl_pinjam'])); ?></td>
            <td><?php echo date('d-m-Y', strtotime($row['tgl_kembali'])); ?></td>
            <td>
                <a href="pengembalian.php?id=<?php echo $row['id']; ?>">Kembalikan</a>
            </td>
        </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='7'>Belum ada data peminjaman</td></tr>";
        }
        ?>
    </table>
    
    <br>
    <a href="index.php">Kembali ke Daftar Buku</a>
</body>
</html>