<?php

namespace App\Support;

use App\Services\SettingsService;
use Illuminate\Support\Facades\Lang;

final class CatalogOptions
{
    /** @var list<string> */
    public const DEFAULT_VENDOR_TYPES = ['vps', 'saas', 'api', 'other'];

    public function __construct(
        private readonly SettingsService $settings,
    ) {}

    /** @return list<string> */
    public static function defaultVendorTypes(): array
    {
        return self::DEFAULT_VENDOR_TYPES;
    }

    /**
     * @return list<string>
     */
    public function vendorTypes(): array
    {
        $raw = $this->settings->get(SettingKeys::CATALOG_VENDOR_TYPES);
        if ($raw === null || $raw === '') {
            return self::DEFAULT_VENDOR_TYPES;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return self::DEFAULT_VENDOR_TYPES;
        }

        $out = [];
        foreach ($decoded as $item) {
            if (! is_string($item)) {
                continue;
            }
            $t = trim($item);
            if ($t !== '') {
                $out[] = $t;
            }
        }

        $out = array_values(array_unique($out));

        return $out === [] ? self::DEFAULT_VENDOR_TYPES : $out;
    }

    /**
     * @return list<string>
     */
    public function serviceOperatingSystems(): array
    {
        $raw = $this->settings->get(SettingKeys::CATALOG_SERVICE_OPERATING_SYSTEMS);
        if ($raw === null || $raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return [];
        }

        $out = [];
        foreach ($decoded as $item) {
            if (! is_string($item)) {
                continue;
            }
            $t = trim($item);
            if ($t !== '') {
                $out[] = $t;
            }
        }

        return array_values(array_unique($out));
    }

    /**
     * @return list<string>
     */
    public static function parseLines(?string $blob): array
    {
        if ($blob === null || trim($blob) === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $blob) ?: [];
        $out = [];
        foreach ($lines as $line) {
            $t = trim((string) $line);
            if ($t !== '') {
                $out[] = $t;
            }
        }

        return array_values(array_unique($out));
    }

    public static function typeOptionLabel(string $value): string
    {
        $key = 'forms.enums.vendor_type.'.$value;

        return Lang::has($key) ? __($key) : $value;
    }
}
