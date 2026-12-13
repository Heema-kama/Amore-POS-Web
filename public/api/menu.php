<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
require_once __DIR__ . '/../../views/config.php';

try {
    echo json_encode(array_map('menuUntukWeb', getActiveMenus()), JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('[api/menu.php] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Gagal memuat menu']);
}