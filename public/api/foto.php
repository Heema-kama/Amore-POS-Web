<?php
require_once __DIR__ . '/../../views/config.php';

$id = $_GET['id'] ?? '';
if (!preg_match('/^[A-Za-z0-9_\-]{1,128}$/', $id)) {
    http_response_code(400);
    exit;
}

try {
    $snap = getFirestore()->collection('menus')->document($id)->snapshot();
    $foto = $snap->exists() ? fotoBiner($snap->data()) : null;
} catch (Throwable $e) {
    error_log('[api/foto.php] ' . $e->getMessage());
    http_response_code(500);
    exit;
}

if ($foto === null) {
    http_response_code(404);
    exit;
}

list($mime, $bytes) = $foto;
$etag = '"' . md5($bytes) . '"';
header('Content-Type: ' . $mime);
header('Cache-Control: public, max-age=300');
header('ETag: ' . $etag);
if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
    http_response_code(304);
    exit;
}
header('Content-Length: ' . strlen($bytes));
echo $bytes;