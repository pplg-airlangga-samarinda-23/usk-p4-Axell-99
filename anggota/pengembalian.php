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

// Proses pengembalian
if(isset($_POST['kembalikan'])) {
    $id_peminjaman = $_POST['id_peminjaman'];
    $id_buku = $_POST['id_buku'];
    
    // Hapus data peminjaman
    $delete = "DELETE FROM peminjaman WHERE id = ?";
    $stmt_delete = mysqli_prepare($koneksi, $delete);
    mysqli_stmt_bind_param($stmt_delete, "i", $id_peminjaman);
    
    if(mysqli_stmt_execute($stmt_delete)) {
        // Update stok buku (tambah 1)
        $update = "UPDATE buku SET stok = stok + 1 WHERE id = ?";
        $stmt_update = mysqli_prepare($koneksi, $update);
        mysqli_stmt_bind_param($stmt_update, "i", $id_buku);
        mysqli_stmt_execute($stmt_update);
        
        echo "<script>alert('Pengembalian berhasil!'); window.location='pengembalian.php';</script>";
        exit;
    } else {
        echo "<script>alert('Pengembalian gagal!');</script>";
    }
}

// Ambil data peminjaman yang sedang dipinjam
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
    <title>Pengembalian Buku</title>
</head>
<body>
    <h1>Pengembalian Buku</h1>
    <p>Login sebagai: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> | <a href="../logout.php">Logout</a></p>
    
    <h2>Daftar Buku yang Sedang Dipinjam</h2>
    
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>ID User</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) { 
                // Hitung keterlambatan
                $tanggal_kembali = strtotime($row['tgl_kembali']);
                $tanggal_sekarang = strtotime(date('Y-m-d'));
                $selisih = $tanggal_sekarang - $tanggal_kembali;
                $hari_terlambat = floor($selisih / (60 * 60 * 24));
                
                $status = "Tepat Waktu";
                $denda = 0;
                if($hari_terlambat > 0) {
                    $status = "Terlambat $hari_terlambat hari";
                    $denda = $hari_terlambat * 1000;
                }
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['judul']); ?></td>
            <td><?php echo htmlspecialchars($row['pengarang']); ?></td>
            <td><?php echo htmlspecialchars($row['id_user']); ?></td>
            <td><?php echo date('d-m-Y', strtotime($row['tgl_pinjam'])); ?></td>
            <td><?php echo date('d-m-Y', strtotime($row['tgl_kembali'])); ?></td>
            <td>
                <?php echo $status; ?>
                <?php if($denda > 0) { ?>
                    <br><small>Denda: Rp <?php echo number_format($denda, 0, ',', '.'); ?></small>
                <?php } ?>
            </td>
            <td>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin mengembalikan buku ini?');">
                    <input type="hidden" name="id_peminjaman" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="id_buku" value="<?php echo $row['id_buku']; ?>">
                    <input type="submit" name="kembalikan" value="Kembalikan">
                </form>
            </td>
        </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='8'>Tidak ada buku yang sedang dipinjam</td></tr>";
        }
        ?>
    </table>
    
    <br>
    <a href="dashboard_anggota.php">Kembali ke Menu Utama</a> | 
    <a href="peminjaman.php">Halaman Peminjaman</a>
</body>
</html>