<?php

include __DIR__.'/../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id'];
    $sql = "SELECT * FROM user WHERE id = ?";
    $book = $koneksi->execute_query($sql, [$id])->fetch_assoc();

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $id = $_POST['id'];

    $sql = "UPDATE user SET username = ?, password = ?, role = ? WHERE id = ?";
    $result = $koneksi->execute_query($sql, [$username, $password, $role, $id]);
    if ($result) {
        header('Location: index.php');
        exit;
    } else {
        echo "Gagal memperbarui user.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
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
            padding: 20px;
        }

        h1 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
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
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #ff8c42;
            box-shadow: 0 0 0 3px rgba(255, 140, 66, 0.1);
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

        a {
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
        }

        a:hover {
            background: #fff5f0;
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            form {
                padding: 30px 20px;
            }

            h1 {
                font-size: 1.5em;
            }
        }
    </style>
</head>
<body>
    <h1>Edit Data Anggota</h1>
    
    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $book['id'] ?>">
        
        <div class="form-item">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" value="<?= htmlspecialchars($book['username']) ?>" required>
        </div>
        
        <div class="form-item">
            <label for="password">Password:</label>
            <input type="text" name="password" id="password" value="<?= htmlspecialchars($book['password']) ?>" required>
        </div>
        
        <div class="form-item">
            <label for="role">Role:</label>
            <input type="text" name="role" id="role" value="<?= htmlspecialchars($book['role']) ?>" required>
        </div>
        
        <button type="submit">Update</button>
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>