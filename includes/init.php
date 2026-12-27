<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
if (!isset($_SESSION['transaksi'])) {
    $_SESSION['transaksi'] = [];
}
require __DIR__ . '/functions.php';
