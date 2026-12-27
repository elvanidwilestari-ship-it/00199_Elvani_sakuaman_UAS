<section class="jatah">
    <p>Aman dibelanjakan per hari</p>
    <b><?= rupiah($jatah) ?></b>
    <p>untuk <?= $sisaHari ?> hari tersisa di bulan ini</p>
</section>
<?php if ($saldo <= 0): ?><p class="pesan gagal">Saldo kosong atau minus. Tahan pengeluaran atau catat pemasukan baru.</p><?php endif; ?>

<table>
    <tr><td>Total pemasukan</td><td class="angka pemasukan"><?= rupiah($masuk) ?></td></tr>
    <tr><td>Total pengeluaran</td><td class="angka pengeluaran"><?= rupiah($keluar) ?></td></tr>
    <tr><th>Saldo</th><th class="angka"><?= rupiah($saldo) ?></th></tr>
</table>

<h2>Pengeluaran per kategori</h2>
<?php if (!$perKategori): ?>
    <p>Belum ada pengeluaran.</p>
<?php else: foreach ($perKategori as $nama => $total): ?>
    <label class="batang"><?= e($nama) ?>: <?= rupiah($total) ?>
        <progress max="<?= $keluar ?>" value="<?= $total ?>"></progress>
    </label>
<?php endforeach; endif; ?>
