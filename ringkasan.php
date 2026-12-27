<?php
require __DIR__ . '/includes/init.php';

extract(hitungRingkasan($_SESSION['transaksi']));
$judul = 'Ringkasan';

require __DIR__ . '/views/header.php';
require __DIR__ . '/views/ringkasan.php';
require __DIR__ . '/views/footer.php';
