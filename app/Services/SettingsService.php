<?php

namespace App\Services;

use App\Models\Setting;
use App\Support\SettingKeys;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

final class SettingsService
{
    private const CACHE_KEY = 'app.settings.all';

    private const CACHE_TTL_SECONDS = 300;

    public function get(string $key, ?string $default = null): ?string
    {
        if (! $this->tableReady()) {
            return $default;
        }

        $all = $this->all();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    /** @return array<string, string|null> */
    public function all(): array
    {
        if (! $this->tableReady()) {
            return [];
        }

        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL_SECONDS, function (): array {
            $rows = Setting::query()->get(['setting_key', 'value']);

            $out = [];
            foreach ($rows as $row) {
                $out[$row->setting_key] = $row->value;
            }

            return $out;
        });
    }

    public function set(string $key, ?string $value, ?string $group = null): void
    {
        if (! $this->tableReady()) {
            return;
        }

        $resolvedGroup = $group ?? SettingKeys::keyToGroup()[$key] ?? SettingKeys::GROUP_SYSTEM;

        Setting::query()->updateOrCreate(
            ['setting_key' => $key],
            ['group' => $resolvedGroup, 'value' => $value]
        );

        $this->forgetCache();
    }

    /** @param  array<string, string|null>  $pairs */
    public function setMany(array $pairs, ?string $group = null): void
    {
        foreach ($pairs as $key => $value) {
            $this->set((string) $key, $value, $group);
        }
    }

    public function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    private function tableReady(): bool
    {
        try {
            return Schema::hasTable('settings');
        } catch (\Throwable) {
            return false;
        }
    }
}
