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
</head>
<body>
    <h1>Edit data Anggota</h1>
    <form action="" method="post">
        <div class ="form-item">
            <input type="hidden" name="id" value="<?= $book['id'] ?>">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" value="<?= $book['username'] ?>">
        </div>
        <div class ="form-item">
            <label for="password">Password:</label>
            <input type="text" name="password" id="password" value="<?= $book['password'] ?>">
        </div>
        <div class ="form-item">
            <label for="role">Role:</label>
            <input type="text" name="role" id="role" value="<?= $book['role'] ?>">
        </div>
        <button type="submit">Update</button> <br>
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>