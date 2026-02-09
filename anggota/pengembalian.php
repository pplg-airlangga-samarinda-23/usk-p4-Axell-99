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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Buku</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffa751 0%, #ffe259 100%);
            min-height: 100vh;
            padding: 20px;
        }

        h1 {
            color: white;
            text-align: center;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        h2 {
            color: #ff8c42;
            margin-bottom: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .user-info {
            padding-bottom: 15px;
            margin-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            text-align: right;
            color: #666;
        }

        .user-info strong {
            color: #ff8c42;
        }

        .user-info a {
            color: #ff8c42;
            text-decoration: none;
            font-weight: 600;
            margin-left: 10px;
        }

        .user-info a:hover {
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
        }

        th {
            background: #ff8c42;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }

        tbody tr:hover {
            background: #fff5f0;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        small {
            color: #d32f2f;
            font-weight: 600;
        }

        input[type="submit"] {
            padding: 8px 16px;
            background: #ff8c42;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover {
            background: #ff7a2e;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(255, 140, 66, 0.3);
        }

        .nav-links {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
            text-align: center;
        }

        .nav-links a {
            padding: 10px 20px;
            background: #ff8c42;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            margin: 0 5px;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            background: #ff7a2e;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            table {
                font-size: 0.9em;
            }

            th, td {
                padding: 8px;
            }

            .nav-links a {
                display: block;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <h1>Pengembalian Buku</h1>
    
    <div class="container">
        <div class="user-info">
            Login sebagai: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> | <a href="../logout.php">Logout</a>
        </div>
        
        <h2>Daftar Buku yang Sedang Dipinjam</h2>
        
        <table border="1" cellpadding="10">
            <thead>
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
            </thead>
            <tbody>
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
                        <form method="POST" style="display:inline; margin:0;" onsubmit="return confirm('Yakin ingin mengembalikan buku ini?');">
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
            </tbody>
        </table>
        
        <div class="nav-links">
            <a href="dashboard_anggota.php">Kembali ke Menu Utama</a>
            <a href="peminjaman.php">Halaman Peminjaman</a>
        </div>
    </div>
</body>
</html>