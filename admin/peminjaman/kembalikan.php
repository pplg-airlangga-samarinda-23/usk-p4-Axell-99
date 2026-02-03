<?php
session_start();
include __DIR__.'/../../koneksi.php';

// Cek apakah ID peminjaman dan ID buku ada
if(!isset($_GET['id']) || !isset($_GET['id_buku'])) {
    header("Location: index.php?error=Data tidak lengkap");
    exit();
}

$id_peminjaman = $_GET['id'];
$id_buku = $_GET['id_buku'];

// Mulai transaksi
mysqli_begin_transaction($koneksi);

try {
    // Hapus data peminjaman
    $sql_delete = "DELETE FROM peminjaman WHERE id = ?";
    $stmt_delete = mysqli_prepare($koneksi, $sql_delete);
    mysqli_stmt_bind_param($stmt_delete, "i", $id_peminjaman);
    
    if(!mysqli_stmt_execute($stmt_delete)) {
        throw new Exception("Gagal menghapus data peminjaman");
    }
    
    // Tambah stok buku kembali
    $sql_update_stok = "UPDATE buku SET stok = stok + 1 WHERE id = ?";
    $stmt_update = mysqli_prepare($koneksi, $sql_update_stok);
    mysqli_stmt_bind_param($stmt_update, "i", $id_buku);
    
    if(!mysqli_stmt_execute($stmt_update)) {
        throw new Exception("Gagal mengembalikan stok buku");
    }
    
    // Commit transaksi jika semua berhasil
    mysqli_commit($koneksi);
    
    // Redirect kembali ke halaman index dengan pesan sukses
    header("Location: index.php?message=Buku berhasil dikembalikan dan stok bertambah");
    exit();
    
} catch (Exception $e) {
    // Rollback jika terjadi error
    mysqli_rollback($koneksi);
    
    // Redirect kembali dengan pesan error
    header("Location: index.php?error=" . urlencode($e->getMessage()));
    exit();
}
?>