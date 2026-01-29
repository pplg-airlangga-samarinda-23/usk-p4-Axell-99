<?php
include __DIR__.'/../../koneksi.php';

$sql = "SELECT * FROM user";
$books = $koneksi -> query($sql)->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Data Anggota</h1>
    <a href="create.php">Tambah</a>
    <table border="1">
        <thead>
            <th>No</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Stok</th>
            <th>Aksi</th>
        </thead>
        <tbody>
            <?php $no=0; foreach ($books as $book): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $book['username'] ?></td>
                    <td><?= $book['password'] ?></td>
                    <td><?= $book['role'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $book['id'] ?>">Edit</a>
                        <a href="delete.php?id=<?= $book['id'] ?>">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table> <br>
    <a href="/../perpustakaan-f2/usk-p4-Axell-99/admin/dashboard_admin.php">Kembali ke dashboard</a>
</body>
</html>