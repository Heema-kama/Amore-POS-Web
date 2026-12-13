<?php
require_once __DIR__ . '/../views/config.php';

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Halaman ini hanya bisa dibuka dari komputer server.');
}

function h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function ringkas($v)
{
    if ($v instanceof \Google\Cloud\Core\Timestamp)
        return 'Timestamp ' . $v->formatAsString();
    if (is_array($v))
        return 'array(' . count($v) . ') ' . mb_substr(json_encode($v, JSON_UNESCAPED_UNICODE), 0, 160);
    if (is_bool($v))
        return $v ? 'true' : 'false';
    if (is_string($v))
        return strlen($v) > 100 ? mb_substr($v, 0, 80) . '... (' . strlen($v) . ' karakter)' : $v;
    if (is_object($v))
        return get_class($v);
    return (string) $v;
}
function tipe($v)
{
    return is_object($v) ? get_class($v) : gettype($v);
}

function tabelField(array $data, $sorot = [])
{
    echo '<table><tr><th>Field</th><th>Tipe</th><th>Isi</th></tr>';
    foreach ($data as $k => $v) {
        $kelas = in_array($k, $sorot, true) ? ' class="hl"' : '';
        echo '<tr' . $kelas . '><td><b>' . h($k) . '</b></td><td>' . h(tipe($v)) . '</td><td>' . h(ringkas($v)) . '</td></tr>';
    }
    echo '</table>';
}

echo '<!doctype html><meta charset="utf-8"><title>Diagnosis Amore</title><style>
body{font:14px/1.5 system-ui,sans-serif;max-width:980px;margin:20px auto;padding:0 14px;color:#0E3A1B}
h1{font-size:24px}h2{margin-top:32px;border-bottom:3px solid #3AD138;padding-bottom:4px}h3{margin:20px 0 6px}
table{border-collapse:collapse;width:100%;margin:6px 0}td,th{border:1px solid #cfe6c8;padding:4px 8px;text-align:left;vertical-align:top;word-break:break-word}
th{background:#F0FCEF}tr.hl td{background:#FFF1B8}.ok{color:#167A27;font-weight:700}.bad{color:#C62828;font-weight:700}
img{max-width:140px;border-radius:10px;border:1px solid #cfe6c8}code{background:#F0FCEF;padding:1px 5px;border-radius:4px}</style>';
echo '<h1>Diagnosis Amore</h1><p>BASE_URL: <code>' . h(BASE_URL) . '</code> &middot; PHP ' . h(PHP_VERSION) . '</p>';

try {
    $fs = getFirestore();

    echo '<h2>Koleksi di Firestore</h2><p>';
    foreach ($fs->collections() as $c)
        echo '<code>' . h($c->id()) . '</code> ';
    echo '</p>';

    echo '<h2>Menu (stok &amp; foto)</h2>';
    $n = 0;
    foreach ($fs->collection('menus')->documents() as $doc) {
        if (!$doc->exists())
            continue;
        if (++$n > 4)
            break;
        $d = $doc->data();
        $fs_ = cariFieldStok($d);
        $ff = cariFieldFoto($d);
        $url = resolveFoto($d, $doc->id());
        echo '<h3>' . h($d['nama'] ?? '(tanpa nama)') . ' <small>(id ' . h($doc->id()) . ')</small></h3>';
        echo '<p>Field stok terdeteksi: ' . ($fs_ ? '<span class="ok">' . h($fs_) . ' = ' . h($d[$fs_]) . '</span>' : '<span class="bad">tidak ada (menu dianggap tanpa stok)</span>') . '<br>';
        echo 'Field foto terdeteksi: ' . ($ff ? '<span class="ok">' . h($ff) . '</span>' : '<span class="bad">tidak ada</span>') . '<br>';
        if ($ff && $url === '')
            echo '<span class="bad">Foto ada tapi tidak bisa dipakai website (kemungkinan path file lokal di HP). Foto harus berupa URL, base64, atau file di Firebase Storage.</span><br>';
        echo 'URL foto untuk website: ' . ($url ? '<code>' . h(mb_substr($url, 0, 140)) . '</code>' : '<span class="bad">kosong</span>') . '</p>';
        if ($url)
            echo '<img src="' . h($url) . '" alt="" onerror="this.outerHTML=\'<span class=bad>Gambar gagal dimuat dari URL itu (cek aturan akses Storage)</span>\'">';
        tabelField($d, array_filter([$fs_, $ff]));
    }
    if ($n === 0)
        echo '<p class="bad">Koleksi <code>menus</code> kosong atau tidak bisa dibaca.</p>';

    echo '<h2>Pesanan terbaru (status)</h2>';
    echo '<p>Ubah status satu pesanan di aplikasi kasir, lalu muat ulang halaman ini untuk melihat field mana yang berubah.</p>';
    $rows = [];
    foreach ($fs->collection('pesanan')->documents() as $doc) {
        if (!$doc->exists())
            continue;
        $d = $doc->data();
        $t = (isset($d['waktu']) && $d['waktu'] instanceof \Google\Cloud\Core\Timestamp) ? $d['waktu']->get()->getTimestamp() : 0;
        $rows[] = [$t, $doc->id(), $d];
    }
    usort($rows, function ($a, $b) {
        return $b[0] <=> $a[0]; });
    foreach (array_slice($rows, 0, 4) as list($t, $id, $d)) {
        $sf = [];
        foreach ($d as $k => $v)
            if (is_string($v) && preg_match('/status|state|tahap|progres/i', (string) $k))
                $sf[] = $k;
        echo '<h3>Pesanan ' . h($id) . ' &middot; ' . h($d['nama_pembeli'] ?? '') . ' &middot; ' . ($t ? h(date('d M H:i', $t)) : 'tanpa waktu') . '</h3>';
        echo '<p>Field status terdeteksi: ' . ($sf ? '<span class="ok">' . h(implode(', ', $sf)) . '</span>' : '<span class="bad">tidak ada field bernama status</span>') . '</p>';
        tabelField($d, $sf);
    }
    if (!$rows)
        echo '<p>Belum ada pesanan.</p>';
} catch (Throwable $e) {
    echo '<p class="bad">Gagal terhubung ke Firestore: ' . h($e->getMessage()) . '</p>';
}