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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku</title>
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
            max-width: 1200px;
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

        form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        input[type="text"] {
            flex: 1;
            min-width: 250px;
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #ff8c42;
            box-shadow: 0 0 0 3px rgba(255, 140, 66, 0.1);
        }

        input[type="submit"], a.button {
            padding: 10px 20px;
            background: #ff8c42;
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        input[type="submit"]:hover, a.button:hover {
            background: #ff7a2e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 140, 66, 0.3);
        }

        p em {
            color: #666;
            font-size: 0.95em;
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
    <h1>Peminjaman Buku</h1>
    
    <div class="container">
        <div class="user-info">
            Login sebagai: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> | <a href="../logout.php">Logout</a>
        </div>
        
        <h2>Daftar Buku Tersedia</h2>
        
        <!-- Form Search -->
        <form method="GET">
            <input type="text" name="search" placeholder="Cari judul atau pengarang..." value="<?php echo htmlspecialchars($search); ?>">
            <input type="submit" value="Cari">
            <?php if(!empty($search)) { ?>
                <a href="peminjaman.php" class="button">Reset</a>
            <?php } ?>
        </form>
        
        <?php if(!empty($search)) { ?>
            <p><em>Hasil pencarian untuk: "<?php echo htmlspecialchars($search); ?>"</em></p>
        <?php } ?>
        
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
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
                        <form method="POST" style="display:inline; margin:0;" onsubmit="return confirm('Pinjam buku ini?');">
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
            </tbody>
        </table>
        
        <div class="nav-links">
            <a href="dashboard_anggota.php">Kembali ke Menu Utama</a>
            <a href="pengembalian.php">Halaman Pengembalian</a>
        </div>
    </div>
</body>
</html>