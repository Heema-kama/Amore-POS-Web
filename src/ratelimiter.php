<?php

class RateLimiter
{
    private $storageDir;

    public function __construct()
    {
        $this->storageDir = __DIR__ . '/../storage/ratelimit/';
        if (!is_dir($this->storageDir)) {
            mkdir($this->storageDir, 0777, true);
        }
    }

    /**
     * @param string $action Nama aksi (misal: 'checkout', 'login')
     * @param int $maxRequests Maksimal request
     * @param int $timeWindow Waktu dalam detik (default 60 detik)
     * @return bool True jika diizinkan, False jika diblokir
     */
    public function check($action, $maxRequests = 5, $timeWindow = 60)
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $filename = $this->storageDir . md5($ip . '_' . $action) . '.json';

        $data = ['count' => 0, 'start_time' => time()];

        if (file_exists($filename)) {
            $data = json_decode(file_get_contents($filename), true);
            if (time() - $data['start_time'] > $timeWindow) {
                $data = ['count' => 0, 'start_time' => time()];
            }
        }

        if ($data['count'] >= $maxRequests) {
            return false;
        }

        $data['count']++;
        file_put_contents($filename, json_encode($data));
        return true;
    }

    public function getRemainingTime($action, $timeWindow = 60)
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $filename = $this->storageDir . md5($ip . '_' . $action) . '.json';
        if (!file_exists($filename))
            return 0;
        $data = json_decode(file_get_contents($filename), true);
        $elapsed = time() - $data['start_time'];
        $remaining = $timeWindow - $elapsed;
        return $remaining > 0 ? $remaining : 0;
    }
}
?>