<?php

// Счётчик общий для всех процессов PHP. Блокировку отпускаем до вызова mail().
function contactRetryAfter(string $fingerprint, bool $sendFailed = false): int
{
    $window = 600;
    $maxAttempts = 5;
    $duplicateDelay = 60;
    // При ограничении open_basedir системный /tmp может быть недоступен сайту.
    $tempDir = ini_get('upload_tmp_dir') ?: sys_get_temp_dir();
    $dir = rtrim($tempDir, '/\\').'/otop-contact-'.hash('sha256', __DIR__);
    if (!is_dir($dir) && !@mkdir($dir, 0700) && !is_dir($dir)) {
        throw new RuntimeException('Cannot create contact rate limit directory');
    }

    $file = fopen($dir.'/attempts.json', 'c+');
    if (!$file) {
        throw new RuntimeException('Cannot open contact rate limit file');
    }

    try {
        if (!flock($file, LOCK_EX)) {
            throw new RuntimeException('Cannot lock contact rate limit file');
        }
        $raw = stream_get_contents($file);
        if ($raw === false) {
            throw new RuntimeException('Cannot read contact rate limit file');
        }
        $history = $raw === '' ? [] : json_decode($raw, true);
        if (!is_array($history)) {
            // После прерванной записи повреждённый счётчик не должен навсегда отключить форму.
            error_log('[contact] Resetting damaged rate limit file');
            $history = [];
        }

        $now = time();
        $ip = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $recent = [];
        $times = [];
        $retryAfter = 0;
        foreach ($history as $attempt) {
            if ($attempt['time'] <= $now - $window) continue;
            if ($attempt['ip'] === $ip) {
                $times[] = $attempt['time'];
                if ($attempt['message'] === $fingerprint) {
                    // При отказе почты разрешаем повторить тот же текст сразу.
                    if ($sendFailed) {
                        $attempt['message'] = '';
                    } else {
                        $retryAfter = max($retryAfter, $attempt['time'] + $duplicateDelay - $now);
                    }
                }
            }
            $recent[] = $attempt;
        }

        if (!$sendFailed) {
            if (count($times) >= $maxAttempts) {
                $retryAfter = max($retryAfter, $times[0] + $window - $now);
            }
            if ($retryAfter > 0) return $retryAfter;
            $recent[] = ['time' => $now, 'ip' => $ip, 'message' => $fingerprint];
        }
        $data = json_encode($recent);
        if (!rewind($file) || !ftruncate($file, 0) || fwrite($file, $data) !== strlen($data) || !fflush($file)) {
            throw new RuntimeException('Cannot save contact rate limit file');
        }
        return 0;
    } finally {
        fclose($file);
    }
}
