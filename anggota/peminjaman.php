<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit;
}

// Include koneksi database
include __DIR__ . '/../koneksi.php';

// Cek apakah koneksi berhasil
if (!isset($koneksi) || $koneksi === null) {
    die("Error: Koneksi database gagal!");
}

// Ambil ID user dari session
$id_user_login = $_SESSION['user_id'];

// Proses peminjaman
if(isset($_POST['pinjam'])) {
    $id_buku = $_POST['id_buku'];
    $tgl_pinjam = date('Y-m-d');
    $tgl_kembali = date('Y-m-d', strtotime('+7 days'));
    
    // Cek stok buku
    $cek_stok = "SELECT stok FROM buku WHERE id = ?";
    $stmt_cek = mysqli_prepare($koneksi, $cek_stok);
    mysqli_stmt_bind_param($stmt_cek, "i", $id_buku);
    mysqli_stmt_execute($stmt_cek);
    $result_cek = mysqli_stmt_get_result($stmt_cek);
    $buku = mysqli_fetch_assoc($result_cek);
    
    if ($buku['stok'] <= 0) {
        echo "<script>alert('Stok buku habis!');</script>";
    } else {
        // Insert data peminjaman dengan id_user dari session
        $insert = "INSERT INTO peminjaman (id_buku, id_user, tgl_pinjam, tgl_kembali) 
                   VALUES (?, ?, ?, ?)";
        
        $stmt_insert = mysqli_prepare($koneksi, $insert);
        mysqli_stmt_bind_param($stmt_insert, "iiss", $id_buku, $id_user_login, $tgl_pinjam, $tgl_kembali);
        
        if(mysqli_stmt_execute($stmt_insert)) {
            // Update stok buku
            $update = "UPDATE buku SET stok = stok - 1 WHERE id = ?";
            $stmt_update = mysqli_prepare($koneksi, $update);
            mysqli_stmt_bind_param($stmt_update, "i", $id_buku);
            mysqli_stmt_execute($stmt_update);
            
            echo "<script>alert('Peminjaman berhasil!'); window.location='peminjaman.php';</script>";
            exit;
        } else {
            echo "<script>alert('Peminjaman gagal!');</script>";
        }
    }
}

// Proses pencarian
$search = "";
if(isset($_GET['search'])) {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
}

// Ambil data buku yang tersedia dengan fitur search
if(!empty($search)) {
    $query = "SELECT * FROM buku WHERE stok > 0 AND (judul LIKE ? OR pengarang LIKE ?)";
    $stmt = mysqli_prepare($koneksi, $query);
    $search_param = "%$search%";
    mysqli_stmt_bind_param($stmt, "ss", $search_param, $search_param);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $query = "SELECT * FROM buku WHERE stok > 0";
    $result = mysqli_query($koneksi, $query);
}

if (!$result) {
    die("Error query: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Peminjaman Buku</title>
</head>
<body>
    <h1>Peminjaman Buku</h1>
    <p>Login sebagai: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> | <a href="../logout.php">Logout</a></p>
    
    <h2>Daftar Buku Tersedia</h2>
    
    <!-- Form Search -->
    <form method="GET" style="margin-bottom: 20px;">
        <input type="text" name="search" placeholder="Cari judul atau pengarang..." value="<?php echo htmlspecialchars($search); ?>" style="padding: 5px; width: 300px;">
        <input type="submit" value="Cari">
        <?php if(!empty($search)) { ?>
            <a href="peminjaman.php">Reset</a>
        <?php } ?>
    </form>
    
    <?php if(!empty($search)) { ?>
        <p><em>Hasil pencarian untuk: "<?php echo htmlspecialchars($search); ?>"</em></p>
    <?php } ?>
    
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>Stok</th>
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
            <td><?php echo htmlspecialchars($row['stok']); ?></td>
            <td>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Pinjam buku ini?');">
                    <input type="hidden" name="id_buku" value="<?php echo $row['id']; ?>">
                    <input type="submit" name="pinjam" value="Pinjam">
                </form>
            </td>
        </tr>
        <?php 
            }
        } else {
            if(!empty($search)) {
                echo "<tr><td colspan='5'>Tidak ada buku yang ditemukan untuk pencarian '$search'</td></tr>";
            } else {
                echo "<tr><td colspan='5'>Tidak ada buku tersedia</td></tr>";
            }
        }
        ?>
    </table>
    
    <br>
    <a href="dashboard_anggota.php">Kembali ke Menu Utama</a> | 
    <a href="pengembalian.php">Halaman Pengembalian</a>
</body>
</html>