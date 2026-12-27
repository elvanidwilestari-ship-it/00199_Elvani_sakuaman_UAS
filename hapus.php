<?php
require __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = input('id');
    $sebelum = count($_SESSION['transaksi']);
    $_SESSION['transaksi'] = array_values(array_filter($_SESSION['transaksi'], fn($t) => $t['id'] !== $id));
    setPesan(count($_SESSION['transaksi']) < $sebelum ? 'Transaksi berhasil dihapus.' : 'Transaksi tidak ditemukan.');
}
redirect('index.php');
