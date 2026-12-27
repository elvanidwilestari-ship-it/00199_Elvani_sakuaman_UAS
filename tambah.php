<?php
require __DIR__ . '/includes/init.php';

$data = ['tanggal' => date('Y-m-d'), 'jenis' => '', 'kategori' => '', 'keterangan' => '', 'nominal' => ''];
$error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($data) as $kunci) $data[$kunci] = input($kunci);
    $error = validasi($data);

    if (!$error) {
        $data['nominal'] = (int) $data['nominal'];
        $_SESSION['transaksi'][] = ['id' => uniqid()] + $data;
        setPesan('Transaksi berhasil ditambahkan.');
        redirect('index.php');
    }
}

$judul = 'Tambah transaksi';
require __DIR__ . '/views/header.php';
require __DIR__ . '/views/form.php';
require __DIR__ . '/views/footer.php';
