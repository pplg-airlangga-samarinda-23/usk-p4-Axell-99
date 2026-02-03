<?php

include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "INSERT INTO user (username, password, role) VALUES (?,?,?)";
    $result = $koneksi->execute_query($sql,[$username, $password, $role]);

    if ($result) {
        header('Location: index.php');
        exit;
    } else {
        echo "Gagal menambahkan buku.";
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
            <label for="username">username</label>
            <input type="text" name="username" id="username">
        </div>
        <div class="form-item">
            <label for="password">Password:</label>
            <input type="text" name="password" id="password">
        </div>
        <div class="form-item">
    <label for="role">Role:</label>
    <select name="role" id="role">
        <option value="">-- Pilih Role --</option>
        <option value="admin">Admin</option>
        <option value="siswa">Siswa</option>
    </select>
</div>
        <button type="submit">Tambah</button>
    </form>
</body>
</html>