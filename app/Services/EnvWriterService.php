<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use PDO;
use PDOException;
use Throwable;

final class EnvWriterService
{
    /** @var list<string> */
    private const ALLOWED_KEYS = [
        'APP_NAME',
        'APP_TIMEZONE',
        'APP_DEBUG',
        'DB_CONNECTION',
        'DB_HOST',
        'DB_PORT',
        'DB_DATABASE',
        'DB_USERNAME',
        'DB_PASSWORD',
        'DB_CHARSET',
        'DB_SSLMODE',
    ];

    public function envPath(): string
    {
        return base_path('.env');
    }

    /**
     * @param  array<string, string|null>  $updates  key => value; null skips key; empty string for DB_PASSWORD may mean "unchanged" when $treatEmptyPasswordAsNoop is true
     * @return array{ok: bool, message?: string}
     */
    public function mergeAndWrite(
        array $updates,
        bool $testDatabaseAfterMerge = false,
        bool $treatEmptyPasswordAsNoop = false,
        bool $clearConfigAfterWrite = true,
    ): array {
        $path = $this->envPath();
        if (! File::exists($path)) {
            return ['ok' => false, 'message' => 'File .env tidak ditemukan.'];
        }

        if (! File::isWritable($path)) {
            return ['ok' => false, 'message' => 'File .env tidak dapat ditulis (izin filesystem).'];
        }

        $allowed = array_intersect_key($updates, array_flip(self::ALLOWED_KEYS));
        if ($allowed === []) {
            return ['ok' => false, 'message' => 'Tidak ada kunci .env yang diizinkan untuk diperbarui.'];
        }

        $original = File::get($path);
        $backupPath = $this->backup($path);

        $parsed = $this->parseEnv($original);
        foreach ($allowed as $key => $value) {
            if ($value === null) {
                continue;
            }
            if ($key === 'DB_PASSWORD' && $treatEmptyPasswordAsNoop && $value === '') {
                continue;
            }
            $parsed[$key] = $value;
        }

        if ($testDatabaseAfterMerge) {
            $test = $this->testDatabaseConnection([
                'DB_CONNECTION' => $parsed['DB_CONNECTION'] ?? 'pgsql',
                'DB_HOST' => $parsed['DB_HOST'] ?? '127.0.0.1',
                'DB_PORT' => $parsed['DB_PORT'] ?? '5432',
                'DB_DATABASE' => $parsed['DB_DATABASE'] ?? '',
                'DB_USERNAME' => $parsed['DB_USERNAME'] ?? '',
                'DB_PASSWORD' => $parsed['DB_PASSWORD'] ?? '',
                'DB_SSLMODE' => $parsed['DB_SSLMODE'] ?? 'prefer',
            ]);
            if (! $test['ok']) {
                return ['ok' => false, 'message' => $test['message'] ?? 'Koneksi database gagal.'];
            }
        }

        $lock = $path.'.lock';
        $handle = @fopen($lock, 'c+');
        if ($handle === false) {
            return ['ok' => false, 'message' => 'Gagal membuat file kunci .env.'];
        }

        try {
            if (! flock($handle, LOCK_EX)) {
                return ['ok' => false, 'message' => 'Gagal mengunci .env.'];
            }

            $merged = $this->applyParsedToContent($original, $parsed);
            try {
                File::put($path, $merged);
            } catch (Throwable $e) {
                try {
                    File::put($path, $original);
                } catch (Throwable) {
                    // ignore
                }

                return ['ok' => false, 'message' => 'Gagal menulis .env: '.$e->getMessage()];
            }

            if ($clearConfigAfterWrite) {
                try {
                    Artisan::call('config:clear');
                } catch (Throwable) {
                    // best-effort
                }
            }
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
            @unlink($lock);
        }

        return ['ok' => true, 'message' => 'Disimpan. Cadangan: '.$backupPath];
    }

    public function backup(string $path): string
    {
        $dir = storage_path('app/backups');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $name = '.env.'.now()->format('Y-m-d_His').'.bak';
        $dest = $dir.DIRECTORY_SEPARATOR.$name;
        File::copy($path, $dest);

        return $dest;
    }

    /**
     * @return array<string, string>
     */
    public function parseEnv(string $content): array
    {
        $out = [];
        foreach (preg_split("/\r\n|\n|\r/", $content) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (! str_contains($line, '=')) {
                continue;
            }
            [$k, $v] = explode('=', $line, 2);
            $k = trim($k);
            $v = trim($v);
            if ($v !== '' && ($v[0] === '"' || $v[0] === "'")) {
                $quote = $v[0];
                if (str_ends_with($v, $quote) && strlen($v) >= 2) {
                    $v = stripcslashes(substr($v, 1, -1));
                }
            }

            $out[$k] = $v;
        }

        return $out;
    }

    /**
     * @param  array<string, string>  $parsed
     */
    public function applyParsedToContent(string $original, array $parsed): string
    {
        $lines = preg_split("/\r\n|\n|\r/", $original);
        $seen = [];

        foreach ($lines as $i => $line) {
            $trim = ltrim($line);
            if ($trim === '' || str_starts_with($trim, '#')) {
                continue;
            }
            if (! str_contains($trim, '=')) {
                continue;
            }
            [$k] = explode('=', $trim, 2);
            $k = trim($k);
            if (! array_key_exists($k, $parsed)) {
                continue;
            }
            $lines[$i] = $k.'='.$this->formatEnvValue($parsed[$k]);
            $seen[$k] = true;
        }

        $append = [];
        foreach ($parsed as $k => $v) {
            if (! isset($seen[$k]) && in_array($k, self::ALLOWED_KEYS, true)) {
                $append[] = $k.'='.$this->formatEnvValue($v);
            }
        }

        $body = implode(PHP_EOL, $lines);
        if ($append !== []) {
            $body .= PHP_EOL.implode(PHP_EOL, $append).PHP_EOL;
        }

        return $body;
    }

    private function formatEnvValue(string $value): string
    {
        if ($value === '') {
            return '""';
        }
        if (preg_match('/[\s#"\'\\\\]/', $value)) {
            return '"'.addcslashes($value, "\\\"\n\r\t\v\f").'"';
        }

        return $value;
    }

    /**
     * @param  array<string, string>  $db
     * @return array{ok: bool, message?: string}
     */
    public function testDatabaseConnection(array $db): array
    {
        $driver = $db['DB_CONNECTION'] ?? 'pgsql';
        $host = $db['DB_HOST'] ?? '127.0.0.1';
        $port = (int) ($db['DB_PORT'] ?? 5432);
        $database = $db['DB_DATABASE'] ?? '';
        $username = $db['DB_USERNAME'] ?? '';
        $password = $db['DB_PASSWORD'] ?? '';
        $sslmode = $db['DB_SSLMODE'] ?? 'prefer';

        if ($database === '') {
            return ['ok' => false, 'message' => 'Nama database wajib diisi untuk uji koneksi.'];
        }

        try {
            if ($driver === 'pgsql') {
                $dsn = sprintf(
                    'pgsql:host=%s;port=%d;dbname=%s;sslmode=%s',
                    $host,
                    $port,
                    $database,
                    $sslmode
                );
            } elseif ($driver === 'mysql') {
                $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $database);
            } else {
                return ['ok' => false, 'message' => 'Driver tidak didukung untuk uji koneksi: '.$driver];
            }

            $pdo = new PDO($dsn, $username, $password, [
                PDO::ATTR_TIMEOUT => 8,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $pdo->query('SELECT 1');

            return ['ok' => true];
        } catch (PDOException $e) {
            return ['ok' => false, 'message' => 'Koneksi gagal: '.$e->getMessage()];
        }
    }
}
