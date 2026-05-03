<?php

namespace App\Support;

use Illuminate\Support\Facades\Process;

/**
 * Release metadata from composer.json and optional Git revision (no manual APP_VERSION).
 */
final class AppReleaseInfo
{
    /** Semantic version from composer.json only. */
    public function version(): string
    {
        $path = base_path('composer.json');
        if (! is_file($path)) {
            return 'dev';
        }

        $json = json_decode((string) file_get_contents($path), true);
        if (! is_array($json)) {
            return 'dev';
        }

        return isset($json['version']) && is_string($json['version']) && $json['version'] !== ''
            ? $json['version']
            : 'dev';
    }

    /** Short Git SHA when repository available; empty otherwise. */
    public function build(): string
    {
        try {
            if (! is_dir(base_path('.git'))) {
                return '';
            }

            $result = Process::path(base_path())->run(['git', 'rev-parse', '--short', 'HEAD']);
            if ($result->successful()) {
                $sha = trim($result->output());

                return $sha !== '' ? $sha : '';
            }
        } catch (\Throwable) {
        }

        return '';
    }

    /** For footer / dashboard, e.g. "0.2.0 · abc1234". */
    public function label(): string
    {
        $v = $this->version();
        $b = $this->build();

        return $b !== '' ? "{$v} · {$b}" : $v;
    }
}
