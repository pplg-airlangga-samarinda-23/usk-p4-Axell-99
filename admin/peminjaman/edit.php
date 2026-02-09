<?php

include __DIR__.'/../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id'];
    $sql = "SELECT * FROM buku WHERE id = ?";
    $book = $koneksi->execute_query($sql, [$id])->fetch_assoc();

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $stok = $_POST['stok'];
    $id = $_POST['id'];

    $sql = "UPDATE buku SET judul = ?, pengarang = ?, stok = ? WHERE id = ?";
    $result = $koneksi->execute_query($sql, [$judul, $pengarang, $stok, $id]);

    if ($result) {
        header('Location: index.php');
        exit;
    } else {
        echo "Gagal memperbarui buku.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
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
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #333;
            padding: 20px;
        }

        h1 {
            color: white;
            font-size: 2.5em;
            margin-bottom: 10px;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        h2 {
            color: #fff5e6;
            font-size: 1.5em;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 300;
        }

        form {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
        }

        .form-item {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #555;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus {
            outline: none;
            border-color: #ff8c42;
            box-shadow: 0 0 0 3px rgba(255, 140, 66, 0.1);
        }

        select {
            cursor: pointer;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #ff8c42;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }

        button:hover {
            background: #ff7a2e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 140, 66, 0.3);
        }

        .back-link {
            display: block;
            text-align: center;
            padding: 12px;
            background: white;
            color: #ff8c42;
            border: 2px solid #ff8c42;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .back-link:hover {
            background: #fff5f0;
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            form {
                padding: 30px 20px;
            }

            h1 {
                font-size: 1.8em;
            }
        }
    </style>
</head>
<body>
    <h1>Edit Buku</h1>
    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $book['id'] ?>">
        <div class="form-item">
            <label for="judul">Judul:</label>
            <input type="text" name="judul" id="judul" value="<?= $book['judul'] ?>" required>
        </div>
        <div class="form-item">
            <label for="pengarang">Pengarang:</label>
            <input type="text" name="pengarang" id="pengarang" value="<?= $book['pengarang'] ?>" required>
        </div>
        <div class="form-item">
            <label for="stok">Stok:</label>
            <input type="number" name="stok" id="stok" value="<?= $book['stok'] ?>" required>
        </div>
        <button type="submit">Update</button>
        <a href="index.php" class="back-link">Kembali</a>
    </form>
</body>
</html>