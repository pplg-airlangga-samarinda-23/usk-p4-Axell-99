<?php
include 'koneksi.php';
// Destroy session
session_destroy();

// Redirect ke halaman login dengan pesan sukses
header('Location: index.php');
exit;
?>