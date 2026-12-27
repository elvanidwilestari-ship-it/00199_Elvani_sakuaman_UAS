<?php
require __DIR__ . '/includes/init.php';

$transaksi = $_SESSION['transaksi'];
usort($transaksi, fn($a, $b) => strcmp($b['tanggal'], $a['tanggal']));
$pesan = ambilPesan();
$judul = 'Daftar transaksi';

require __DIR__ . '/views/header.php';
require __DIR__ . '/views/daftar.php';
require __DIR__ . '/views/footer.php';
