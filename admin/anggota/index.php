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
    <title>Data Anggota</title>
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        a {
            padding: 10px 20px;
            background: #ff8c42;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            margin-bottom: 20px;
        }

        a:hover {
            background: #ff7a2e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 140, 66, 0.3);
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

        td a {
            padding: 6px 12px;
            font-size: 0.9em;
            margin: 0 3px;
        }

        .back-link {
            background: white;
            color: #ff8c42;
            border: 2px solid #ff8c42;
            margin-top: 20px;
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
        }
    </style>
</head>
<body>
    <h1>Data Anggota</h1>
    
    <div class="container">
        <a href="create.php">Tambah Anggota</a>
        
        <table border="1">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach ($books as $book): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($book['username']) ?></td>
                        <td><?= htmlspecialchars($book['password']) ?></td>
                        <td><?= htmlspecialchars($book['role']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $book['id'] ?>">Edit</a>
                            <a href="delete.php?id=<?= $book['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <br>
        <a href="/../perpustakaan-f2/usk-p4-Axell-99/admin/dashboard_admin.php" class="back-link">Kembali ke Dashboard</a>
    </div>
</body>
</html>