<?php
$judul = $judul ?? 'Pesan Makanan';
$scriptTambahan = $scriptTambahan ?? '';
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#3AD138">
<title><?= htmlspecialchars($judul) ?> - Amore</title>
<link rel="icon" type="image/jpeg" href="<?= BASE_URL ?>/assets/logo.jpeg">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito+Sans:wght@400;600;700;800&display=swap"
    rel="stylesheet">

<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script src="<?= BASE_URL ?>/assets/tailwind-config.js"></script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">

<script>window.AMORE = { base: '<?= BASE_URL ?>' };</script>

<script defer src="<?= BASE_URL ?>/assets/keranjang.js"></script>
<?php if ($scriptTambahan !== ''): ?>
    <script defer src="<?= BASE_URL ?>/assets/<?= htmlspecialchars($scriptTambahan) ?>"></script>
<?php endif; ?>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>