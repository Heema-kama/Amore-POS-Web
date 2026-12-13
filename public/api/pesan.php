<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require_once __DIR__ . '/../../views/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$nama = sanitizeInput($input['nama'] ?? '');
$items = $input['items'] ?? [];

if (empty($nama) || empty($items)) {
    http_response_code(400);
    echo json_encode(['error' => 'Nama dan items wajib diisi']);
    exit;
}

try {
    $id = buatPesananBaru($nama, $items);
    echo json_encode(['success' => true, 'pesanan_id' => $id]);
} catch (PesananException $e) {
    http_response_code(409);
    echo json_encode(['error' => $e->getMessage()]);
} catch (Throwable $e) {
    error_log('[pesan.php] ' . $e->getMessage());
    http_response_code(500);
    $out = ['error' => 'Pesanan belum bisa dikirim. Coba lagi sebentar lagi.'];
    if (in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) $out['detail'] = $e->getMessage();
    echo json_encode($out);
}