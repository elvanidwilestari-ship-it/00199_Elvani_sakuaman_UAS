<?php
const JENIS = ['pemasukan' => 'Pemasukan', 'pengeluaran' => 'Pengeluaran'];
const KATEGORI = ['Uang saku', 'Makan', 'Transportasi', 'Kuliah', 'Lainnya'];

// Mencegah XSS saat menampilkan data
function e($teks) { return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8'); }

function rupiah($angka) {
    return ($angka < 0 ? '-' : '') . 'Rp' . number_format(abs($angka), 0, ',', '.');
}

// Ambil nilai POST sebagai teks tanpa spasi di ujung
function input($nama) {
    $nilai = $_POST[$nama] ?? '';
    return is_string($nilai) ? trim($nilai) : '';
}

function validasi(array $d) {
    $error = [];
    $label = ['tanggal' => 'Tanggal', 'jenis' => 'Jenis', 'kategori' => 'Kategori',
              'keterangan' => 'Keterangan', 'nominal' => 'Nominal'];
    foreach ($label as $kunci => $nama) {
        if ($d[$kunci] === '') $error[$kunci] = "$nama wajib diisi.";
    }
    if (!isset($error['tanggal'])) {
        $t = DateTime::createFromFormat('Y-m-d', $d['tanggal']);
        if (!$t || $t->format('Y-m-d') !== $d['tanggal']) $error['tanggal'] = 'Tanggal tidak valid.';
    }
    if (!isset($error['jenis']) && !array_key_exists($d['jenis'], JENIS)) $error['jenis'] = 'Jenis tidak tersedia.';
    if (!isset($error['kategori']) && !in_array($d['kategori'], KATEGORI, true)) $error['kategori'] = 'Kategori tidak tersedia.';
    if (!isset($error['keterangan']) && strlen($d['keterangan']) > 100) $error['keterangan'] = 'Keterangan maksimal 100 karakter.';
    if (!isset($error['nominal']) && !preg_match('/^[1-9][0-9]{0,11}$/', $d['nominal'])) {
        $error['nominal'] = 'Nominal harus angka bulat lebih dari 0, tanpa titik atau koma.';
    }
    return $error;
}

function hitungRingkasan(array $data) {
    $masuk = 0; $keluar = 0; $perKategori = [];
    foreach ($data as $t) {
        if ($t['jenis'] === 'pemasukan') {
            $masuk += $t['nominal'];
        } else {
            $keluar += $t['nominal'];
            $perKategori[$t['kategori']] = ($perKategori[$t['kategori']] ?? 0) + $t['nominal'];
        }
    }
    arsort($perKategori);
    $saldo = $masuk - $keluar;
    $sisaHari = (int) date('t') - (int) date('j') + 1;
    $jatah = $saldo > 0 ? intdiv($saldo, $sisaHari) : 0;
    return compact('masuk', 'keluar', 'saldo', 'perKategori', 'sisaHari', 'jatah');
}

// Pesan sekali tampil setelah redirect
function setPesan($pesan) { $_SESSION['pesan'] = $pesan; }
function ambilPesan() {
    $pesan = $_SESSION['pesan'] ?? '';
    unset($_SESSION['pesan']);
    return $pesan;
}

function redirect($tujuan) { header("Location: $tujuan"); exit; }
