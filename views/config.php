<?php
require_once __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/firestore.php';
require_once __DIR__ . '/../src/menuservice.php';
require_once __DIR__ . '/../src/pengaturanservice.php';
require_once __DIR__ . '/../src/ratelimiter.php';
require_once __DIR__ . '/../src/pesananservice.php';

function loadEnv($path)
{
    if (!file_exists($path))
        return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0)
            continue;
        list($name, $value) = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value);
    }
}
loadEnv(__DIR__ . '/../.env');

$skema = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$dasar = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$dasar = preg_replace('#/api$#', '', $dasar); // skrip di public/api/ tetap menunjuk ke public/
define('BASE_URL', $skema . '://' . $host . $dasar);
?>