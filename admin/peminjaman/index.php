<?php
session_start();
include __DIR__.'/../../koneksi.php';

// Proses pencarian
$search = "";
if(isset($_GET['search'])) {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
}

// Query dengan fitur search
if(!empty($search)) {
    $sql = "SELECT * FROM buku WHERE judul LIKE ? OR pengarang LIKE ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    $search_param = "%$search%";
    mysqli_stmt_bind_param($stmt, "ss", $search_param, $search_param);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $books = mysqli_fetch_all($result, MYSQLI_ASSOC);
} else {
    $sql = "SELECT * FROM buku";
    $result = mysqli_query($koneksi, $sql);
    $books = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku</title>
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
            margin-bottom: 15px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .message strong {
            font-weight: 600;
        }

        p:has(strong) {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #28a745;
        }

        p em {
            color: #666;
            font-size: 0.95em;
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

        input[type="submit"], a {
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

        input[type="submit"]:hover, a:hover {
            background: #ff7a2e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 140, 66, 0.3);
        }

        button {
            padding: 8px 15px;
            background: #ff8c42;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #ff7a2e;
            transform: translateY(-1px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        thead {
            background: #ff8c42;
            color: white;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9em;
            letter-spacing: 0.5px;
        }

        tbody tr:hover {
            background: #fff5f0;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background-color: white;
            margin: 3% auto;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 1000px;
            box-shadow: 0 10px 50px rgba(0,0,0,0.3);
            animation: slideDown 0.3s;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 32px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s;
        }

        .close:hover {
            color: #ff8c42;
        }

        .action-links a {
            margin: 0 5px;
            font-size: 0.9em;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            background: white;
            color: #ff8c42;
            border: 2px solid #ff8c42;
        }

        .back-link:hover {
            background: #fff5f0;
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

            .modal-content {
                width: 95%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <h1>Data Buku</h1>
    
    <div class="container">
        <!-- Pesan Sukses/Error -->
        <?php if(isset($_GET['message'])): ?>
            <p><strong>Sukses:</strong> <?= htmlspecialchars($_GET['message']) ?></p>
        <?php endif; ?>
        
        <?php if(isset($_GET['error'])): ?>
            <p><strong>Error:</strong> <?= htmlspecialchars($_GET['error']) ?></p>
        <?php endif; ?>
        
        <!-- Form Search -->
        <form method="GET">
            <input type="text" name="search" placeholder="Cari judul atau pengarang..." value="<?php echo htmlspecialchars($search); ?>">
            <input type="submit" value="Cari">
            <?php if(!empty($search)) { ?>
                <a href="index.php">Reset</a>
            <?php } ?>
        </form>
        
        <?php if(!empty($search)) { ?>
            <p><em>Hasil pencarian untuk: "<?php echo htmlspecialchars($search); ?>"</em></p>
        <?php } ?>
        
        <br>
        <a href="create.php">Tambah Buku</a>
        <br><br>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Stok</th>
                    <th>Dipinjam</th>
                    <th>Peminjam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if(count($books) > 0) {
                    $no = 1; 
                    foreach ($books as $book): 
                        // Hitung jumlah buku yang sedang dipinjam
                        $query_pinjam = "SELECT COUNT(*) as jumlah FROM peminjaman WHERE id_buku = ?";
                        $stmt_pinjam = mysqli_prepare($koneksi, $query_pinjam);
                        mysqli_stmt_bind_param($stmt_pinjam, "i", $book['id']);
                        mysqli_stmt_execute($stmt_pinjam);
                        $result_pinjam = mysqli_stmt_get_result($stmt_pinjam);
                        $data_pinjam = mysqli_fetch_assoc($result_pinjam);
                        $jumlah_dipinjam = $data_pinjam['jumlah'];
                        
                        // Ambil data peminjam untuk buku ini
                        $query_peminjam = "SELECT peminjaman.*, user.username 
                                          FROM peminjaman 
                                          LEFT JOIN user ON peminjaman.id_user = user.id 
                                          WHERE peminjaman.id_buku = ?
                                          ORDER BY peminjaman.tgl_pinjam DESC";
                        $stmt_peminjam = mysqli_prepare($koneksi, $query_peminjam);
                        mysqli_stmt_bind_param($stmt_peminjam, "i", $book['id']);
                        mysqli_stmt_execute($stmt_peminjam);
                        $result_peminjam = mysqli_stmt_get_result($stmt_peminjam);
                        $peminjam_list = mysqli_fetch_all($result_peminjam, MYSQLI_ASSOC);
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($book['judul']) ?></td>
                        <td><?= htmlspecialchars($book['pengarang']) ?></td>
                        <td><?= htmlspecialchars($book['stok']) ?></td>
                        <td><?= $jumlah_dipinjam ?></td>
                        <td>
                            <?php if($jumlah_dipinjam > 0) : ?>
                                <button onclick="showModal('modal<?= $book['id'] ?>')">Lihat (<?= $jumlah_dipinjam ?> peminjam)</button>
                                
                                <!-- Modal untuk detail peminjam -->
                                <div id="modal<?= $book['id'] ?>" class="modal">
                                    <div class="modal-content">
                                        <span onclick="closeModal('modal<?= $book['id'] ?>')" class="close">&times;</span>
                                        <h2>Daftar Peminjam: <?= htmlspecialchars($book['judul']) ?></h2>
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>ID User</th>
                                                    <th>Nama</th>
                                                    <th>Tgl Pinjam</th>
                                                    <th>Tgl Kembali</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                $no_peminjam = 1;
                                                foreach($peminjam_list as $peminjam): 
                                                    // Hitung keterlambatan
                                                    $tgl_kembali = strtotime($peminjam['tgl_kembali']);
                                                    $tgl_sekarang = strtotime(date('Y-m-d'));
                                                    $selisih = $tgl_sekarang - $tgl_kembali;
                                                    $hari_terlambat = floor($selisih / (60 * 60 * 24));
                                                    
                                                    $status = "Tepat Waktu";
                                                    if($hari_terlambat > 0) {
                                                        $status = "Terlambat $hari_terlambat hari";
                                                    }
                                                ?>
                                                <tr>
                                                    <td><?= $no_peminjam++ ?></td>
                                                    <td><?= htmlspecialchars($peminjam['id_user']) ?></td>
                                                    <td>
                                                        <?php 
                                                        if(isset($peminjam['nama']) && !empty($peminjam['nama'])) {
                                                            echo htmlspecialchars($peminjam['nama']);
                                                        } else if(isset($peminjam['username']) && !empty($peminjam['username'])) {
                                                            echo htmlspecialchars($peminjam['username']);
                                                        } else {
                                                            echo "-";
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?= date('d-m-Y', strtotime($peminjam['tgl_pinjam'])) ?></td>
                                                    <td><?= date('d-m-Y', strtotime($peminjam['tgl_kembali'])) ?></td>
                                                    <td><?= $status ?></td>
                                                    <td class="action-links">
                                                        <a href="kembalikan.php?id=<?= $peminjam['id'] ?>&id_buku=<?= $book['id'] ?>" 
                                                           onclick="return confirm('Yakin ingin mengembalikan buku ini?')">
                                                            Kembalikan
                                                        </a>
                                                        |
                                                        <a href="edit_peminjaman.php?id=<?= $peminjam['id'] ?>">
                                                            Edit
                                                        </a>
                                                        |
                                                        <a href="delete_peminjaman.php?id=<?= $peminjam['id'] ?>&id_buku=<?= $book['id'] ?>" 
                                                           onclick="return confirm('Yakin ingin menghapus data peminjaman ini?')">
                                                            Hapus
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="action-links">
                            <a href="edit.php?id=<?= $book['id'] ?>">Edit</a>
                            |
                            <a href="delete.php?id=<?= $book['id'] ?>" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php 
                    endforeach;
                } else {
                    if(!empty($search)) {
                        echo "<tr><td colspan='7'>Tidak ada buku yang ditemukan untuk pencarian '$search'</td></tr>";
                    } else {
                        echo "<tr><td colspan='7'>Belum ada data buku</td></tr>";
                    }
                }
                ?>
            </tbody>
        </table>
        
        <br>
        <a href="/../perpustakaan-f2/usk-p4-Axell-99/admin/dashboard_admin.php" class="back-link">Kembali ke Dashboard</a>
    </div>
    
    <script>
        function showModal(modalId) {
            document.getElementById(modalId).style.display = "block";
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = "none";
        }
        
        window.onclick = function(event) {
            var modals = document.querySelectorAll('[id^="modal"]');
            for (var i = 0; i < modals.length; i++) {
                if (event.target == modals[i]) {
                    modals[i].style.display = "none";
                }
            }
        }
    </script>
</body>
</html>