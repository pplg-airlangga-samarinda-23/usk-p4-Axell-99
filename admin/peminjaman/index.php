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
        .peminjam-list {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.4);
        }
        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 50%;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover {
            color: black;
        }
    </style>
</head>
<body>
    <h1>Data Buku</h1>
    
    <!-- Form Search -->
    <form method="GET" style="margin-bottom: 20px;">
        <input type="text" name="search" placeholder="Cari judul atau pengarang..." value="<?php echo htmlspecialchars($search); ?>" style="padding: 5px; width: 300px;">
        <input type="submit" value="Cari">
        <?php if(!empty($search)) { ?>
            <a href="index.php">Reset</a>
        <?php } ?>
    </form>
    
    <?php if(!empty($search)) { ?>
        <p><em>Hasil pencarian untuk: "<?php echo htmlspecialchars($search); ?>"</em></p>
    <?php } ?>
    
    <a href="create.php">Tambah Buku</a>
    
    <table border="1" cellpadding="10">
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
                        <?php if($jumlah_dipinjam > 0): ?>
                            <a href="#" onclick="showModal('modal<?= $book['id'] ?>'); return false;">
                                Lihat (<?= $jumlah_dipinjam ?> peminjam)
                            </a>
                            
                            <!-- Modal untuk detail peminjam -->
                            <div id="modal<?= $book['id'] ?>" class="modal">
                                <div class="modal-content">
                                    <span class="close" onclick="closeModal('modal<?= $book['id'] ?>')">&times;</span>
                                    <h2>Daftar Peminjam: <?= htmlspecialchars($book['judul']) ?></h2>
                                    <table border="1" cellpadding="5" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>ID User</th>
                                                <th>Nama</th>
                                                <th>Tgl Pinjam</th>
                                                <th>Tgl Kembali</th>
                                                <th>Status</th>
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
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php else: ?>
                            <span style="color: #999;">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $book['id'] ?>">Edit</a>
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
    <a href="/../perpustakaan-f2/usk-p4-Axell-99/admin/dashboard_admin.php">Kembali ke Dashboard</a>
    
    <script>
        function showModal(modalId) {
            document.getElementById(modalId).style.display = "block";
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = "none";
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            var modals = document.getElementsByClassName('modal');
            for (var i = 0; i < modals.length; i++) {
                if (event.target == modals[i]) {
                    modals[i].style.display = "none";
                }
            }
        }
    </script>
</body>
</html>