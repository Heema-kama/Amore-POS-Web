<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
require_once __DIR__ . '/../../views/config.php';

$nama = sanitizeInput($_GET['nama'] ?? '');

if ($nama === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Nama diperlukan']);
    exit;
}

try {
    $firestore = getFirestore();
    $pesananRef = $firestore->collection('pesanan')->where('nama_pembeli', '=', $nama)->documents();

    $batas = time() - 24 * 3600;
    $hasil = [];
    foreach ($pesananRef as $doc) {
        if (!$doc->exists()) continue;
        $data = $doc->data();

        $detik = null;
        if (isset($data['waktu']) && $data['waktu'] instanceof \Google\Cloud\Core\Timestamp) {
            $dt = $data['waktu']->get();
            $detik = $dt->getTimestamp();
            $data['waktu'] = $dt->format(DATE_ATOM);
        } else {
            unset($data['waktu']);
        }
        if ($detik !== null && $detik < $batas) continue;

        $semua = [];
        $bayar = '';
        foreach ($data as $k => $v) {
            if (!is_string($v) || $v === '') continue;
            if (!preg_match('/status|state|tahap|progres/i', (string)$k)) continue;
            $semua[] = $v;
            if (preg_match('/bayar|payment|lunas/i', (string)$k)) $bayar = $v;
        }
        $data['status_semua'] = array_values(array_unique($semua));
        $data['pembayaran'] = $bayar;
        if (!isset($data['status']) && $semua) $data['status'] = $semua[0];

        $hasil[] = array_merge(['id' => $doc->id(), '_t' => $detik ?? 0], $data);
    }

    usort($hasil, function ($a, $b) { return $b['_t'] <=> $a['_t']; });
    $hasil = array_slice($hasil, 0, 20);
    foreach ($hasil as &$h) unset($h['_t']);

    echo json_encode($hasil, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('[api/status.php] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Gagal memuat pesanan']);
}