<?php
require_once __DIR__.'/../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password!
    $role = $_POST['role'];

    $sql = "INSERT INTO user (username, password, role) VALUES (?,?,?)";
    $result = $koneksi->execute_query($sql, [$username, $password, $role]);

    if ($result) {
        header('Location: index.php');
        exit;
    } else {
        echo "Gagal menambahkan pengguna.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota</title>
</head>
<body>
    <h1>Tambah Anggota</h1>

    <form action="" method="post">
        <div class="form-item">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required>
        </div>
        <div class="form-item">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="form-item">
            <label for="role">Role:</label>
            <input type="text" name="role" id="role" required>
        </div>
        <button type="submit">Tambah</button>
    </form>
</body>
</html>