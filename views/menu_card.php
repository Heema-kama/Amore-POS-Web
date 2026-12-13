<?php
if (!defined('STOK_RENDAH')) define('STOK_RENDAH', 5);

function infoStok($stok) {
    if ($stok === null) return null;
    if ($stok <= 0) return ['kelas' => 'habis', 'label' => 'Habis', 'ikon' => 'ban'];
    if ($stok <= STOK_RENDAH) return ['kelas' => 'rendah', 'label' => 'Sisa ' . $stok, 'ikon' => 'alert'];
    return ['kelas' => 'ada', 'label' => 'Stok ' . $stok, 'ikon' => 'box'];
}

function renderMenuCard(array $menu, $bisaPesan = true) {
    $stok = $menu['stok'] ?? null;
    $info = infoStok($stok);
    $habis = ($stok !== null && $stok <= 0);

    $foto = $menu['gambar_url'] ?? '';
    $src = '';
    if ($foto !== '') {
        $src = (strpos($foto, 'http') === 0) ? $foto : BASE_URL . '/' . ltrim($foto, '/');
    }
    $h = function ($teks) { return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8'); };
?>

    <article class="menu-card<?= $habis ? ' is-habis' : '' ?>"
             data-id="<?= $h($menu['id']) ?>"
             data-nama="<?= $h($menu['nama']) ?>"
             data-harga="<?= (int)$menu['harga'] ?>"
             data-kategori="<?= $h($menu['kategori'] ?? '') ?>"
             data-stok="<?= $stok === null ? '' : (int)$stok ?>">
        <div class="thumb">
            <svg class="i ph" aria-hidden="true"><use href="#i-bowl"/></svg>
            <?php if ($src !== ''): ?>
                <img src="<?= $h($src) ?>" alt="" loading="lazy" onerror="this.remove()">
            <?php endif; ?>
        </div>
        <div class="menu-body">
            <div>
                <h4 class="menu-name"><?= $h($menu['nama']) ?></h4>
            </div>
            <p class="menu-price"><?= formatRupiah($menu['harga']) ?></p>
            <div class="menu-foot">
                <span class="stok<?= $info ? ' stok-' . $info['kelas'] : '' ?>" data-role="stok" <?= $info ? '' : ' hidden' ?>>
                    <?php if ($info): ?>
                        <svg class="i" aria-hidden="true"><use href="#i-<?= $info['ikon'] ?>"/></svg><?= $h($info['label']) ?>
                    <?php endif; ?>
                </span>
                <?php if ($bisaPesan): ?>
                    <div class="menu-action" data-role="aksi"></div>
                <?php endif; ?>
            </div>
        </div>
    </article>
    <?php
}
?>