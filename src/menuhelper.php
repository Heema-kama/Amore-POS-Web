<?php
const FIELD_STOK = [
    'stok_porsi',
    'stok_pori',
    'stok',
    'stock',
    'sisa_porsi',
    'sisa_stok',
    'jumlah_stok',
    'stok_tersedia',
    'porsi_tersedia',
    'porsi'
];
const ABAIKAN_STOK = '/modal|harga|bahan|biaya|hpp|cost|price|minimal|minimum|batas|ambang|peringatan|rendah|alert|terjual|sold/i';

const FIELD_FOTO = [
    'foto',
    'foto_url',
    'fotoUrl',
    'foto_menu',
    'gambar',
    'gambar_url',
    'gambarUrl',
    'image',
    'image_url',
    'imageUrl',
    'photo',
    'photo_url',
    'photoUrl',
    'img',
    'url_foto'
];

function cariFieldStok(array $data)
{
    foreach (FIELD_STOK as $f) {
        if (array_key_exists($f, $data) && is_numeric($data[$f]))
            return $f;
    }
    foreach ($data as $k => $v) {
        if (
            is_numeric($v) && preg_match('/stok|stock|porsi|pori|sisa/i', (string) $k)
            && !preg_match(ABAIKAN_STOK, (string) $k)
        ) {
            return (string) $k;
        }
    }
    return null;
}

function ambilStok(array $data)
{
    $f = cariFieldStok($data);
    return $f === null ? null : (int) $data[$f];
}

function cariFieldFoto(array $data)
{
    foreach (FIELD_FOTO as $f) {
        if (isset($data[$f]) && is_string($data[$f]) && trim($data[$f]) !== '')
            return $f;
    }
    foreach ($data as $k => $v) {
        if (is_string($v) && trim($v) !== '' && preg_match('/foto|gambar|image|photo|img/i', (string) $k))
            return (string) $k;
    }
    return null;
}

function mirip_base64($teks)
{
    return strlen($teks) > 200 && preg_match('/^[A-Za-z0-9+\/=\r\n]+$/', substr($teks, 0, 400)) === 1;
}

function tebakMime($bytes)
{
    if (strncmp($bytes, "\xFF\xD8\xFF", 3) === 0)
        return 'image/jpeg';
    if (strncmp($bytes, "\x89PNG", 4) === 0)
        return 'image/png';
    if (strncmp($bytes, 'GIF8', 4) === 0)
        return 'image/gif';
    if (strncmp($bytes, 'RIFF', 4) === 0 && substr($bytes, 8, 4) === 'WEBP')
        return 'image/webp';
    return 'image/jpeg';
}

function fotoBiner(array $data)
{
    $f = cariFieldFoto($data);
    if ($f === null)
        return null;
    $v = trim($data[$f]);
    if (stripos($v, 'data:image') === 0) {
        $pos = strpos($v, ',');
        if ($pos === false)
            return null;
        $bytes = base64_decode(substr($v, $pos + 1), true);
    } elseif (mirip_base64($v)) {
        $bytes = base64_decode($v, true);
    } else {
        return null;
    }
    if ($bytes === false || $bytes === '')
        return null;
    return [tebakMime($bytes), $bytes];
}

function urlStorage($bucket, $path)
{
    return 'https://firebasestorage.googleapis.com/v0/b/' . rawurlencode($bucket) . '/o/' . rawurlencode(ltrim($path, '/')) . '?alt=media';
}

function resolveFoto(array $data, $menuId)
{
    $f = cariFieldFoto($data);
    if ($f === null)
        return '';
    $v = trim($data[$f]);

    if (preg_match('#^https?://#i', $v))
        return $v;

    if (stripos($v, 'data:image') === 0 || mirip_base64($v)) {
        return BASE_URL . '/api/foto.php?id=' . rawurlencode((string) $menuId);
    }

    if (preg_match('#^(file://|content://|/data/|/storage/|/var/|/private/|[A-Za-z]:\\\\)#', $v))
        return '';

    if (preg_match('#^gs://([^/]+)/(.+)$#', $v, $m))
        return urlStorage($m[1], $m[2]);

    $publik = __DIR__ . '/../public/';
    $nama = basename($v);
    if ($nama !== '' && is_file($publik . 'assets/img/menu/' . $nama)) {
        return BASE_URL . '/assets/img/menu/' . rawurlencode($nama);
    }
    if (strpos($v, '..') === false && is_file($publik . ltrim($v, '/'))) {
        return BASE_URL . '/' . ltrim($v, '/');
    }

    $bucket = $_ENV['FIREBASE_STORAGE_BUCKET'] ?? '';
    if ($bucket === '' && !empty($_ENV['FIREBASE_PROJECT_ID']))
        $bucket = $_ENV['FIREBASE_PROJECT_ID'] . '.firebasestorage.app';
    if ($bucket !== '' && preg_match('#\.(jpe?g|png|webp|gif)$#i', $v))
        return urlStorage($bucket, $v);

    return '';
}

function menuUntukWeb(array $m)
{
    return [
        'id' => (string) $m['id'],
        'nama' => (string) $m['nama'],
        'harga' => (int) $m['harga'],
        'foto' => (string) ($m['gambar_url'] ?? ''),
        'kategori' => (string) ($m['kategori'] ?? ''),
        'stok' => ($m['stok'] ?? null) === null ? null : (int) $m['stok'],
    ];
}

function menuAktif(array $data)
{
    return isset($data['is_active']) ? ($data['is_active'] == 1) : true;
}
