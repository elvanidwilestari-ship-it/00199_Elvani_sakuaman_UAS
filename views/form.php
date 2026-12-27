<?php $pesanError = fn($k) => isset($error[$k]) ? '<small class="error">' . e($error[$k]) . '</small>' : ''; ?>
<?php if ($error): ?><p class="pesan gagal" role="alert">Data belum disimpan. Periksa isian yang ditandai.</p><?php endif; ?>

<form class="isian" method="post" action="tambah.php" novalidate>
    <label>Tanggal
        <input type="date" name="tanggal" value="<?= e($data['tanggal']) ?>">
    </label><?= $pesanError('tanggal') ?>

    <label>Jenis
        <select name="jenis">
            <option value="">Pilih jenis</option>
            <?php foreach (JENIS as $nilai => $nama): ?>
                <option value="<?= $nilai ?>" <?= $data['jenis'] === $nilai ? 'selected' : '' ?>><?= $nama ?></option>
            <?php endforeach; ?>
        </select>
    </label><?= $pesanError('jenis') ?>

    <label>Kategori
        <select name="kategori">
            <option value="">Pilih kategori</option>
            <?php foreach (KATEGORI as $k): ?>
                <option <?= $data['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
            <?php endforeach; ?>
        </select>
    </label><?= $pesanError('kategori') ?>

    <label>Keterangan
        <input type="text" name="keterangan" maxlength="100" placeholder="Contoh: makan siang" value="<?= e($data['keterangan']) ?>">
    </label><?= $pesanError('keterangan') ?>

    <label>Nominal (Rp)
        <input type="text" name="nominal" inputmode="numeric" placeholder="15000" value="<?= e($data['nominal']) ?>">
    </label><?= $pesanError('nominal') ?>

    <button>Simpan transaksi</button>
</form>
