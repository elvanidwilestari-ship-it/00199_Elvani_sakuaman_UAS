<?php if ($pesan): ?><p class="pesan" role="status"><?= e($pesan) ?></p><?php endif; ?>

<?php if (!$transaksi): ?>
    <p>Belum ada transaksi. <a href="tambah.php">Catat transaksi pertama</a>.</p>
<?php else: ?>
    <div class="gulir">
    <table>
        <tr><th>Tanggal</th><th>Keterangan</th><th>Kategori</th><th class="angka">Nominal</th><th>Aksi</th></tr>
        <?php foreach ($transaksi as $t): ?>
        <tr>
            <td><?= e(date('d/m/Y', strtotime($t['tanggal']))) ?></td>
            <td><?= e($t['keterangan']) ?></td>
            <td><?= e($t['kategori']) ?></td>
            <td class="angka <?= e($t['jenis']) ?>"><?= $t['jenis'] === 'pemasukan' ? '+' : '-' ?><?= rupiah($t['nominal']) ?></td>
            <td>
                <form action="hapus.php" method="post" onsubmit="return confirm('Hapus transaksi ini?')">
                    <input type="hidden" name="id" value="<?= e($t['id']) ?>">
                    <button class="hapus">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div>
<?php endif; ?>
