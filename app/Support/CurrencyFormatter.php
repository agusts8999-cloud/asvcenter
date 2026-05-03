<?php

namespace App\Support;

use App\Services\SettingsService;

final class CurrencyFormatter
{
    public function __construct(
        private readonly SettingsService $settings,
    ) {}

    public function formatMoney(?string $amount, string $currencyCode): string
    {
        if ($amount === null || $amount === '') {
            return '—';
        }

        $normalized = bcadd((string) $amount, '0', 2);
        $symbol = $this->resolveSymbol(strtoupper($currencyCode));
        $position = $this->resolveSymbolPosition();

        $formattedNumber = $this->formatDecimalInternal($normalized, 2);

        if ($position === 'suffix') {
            return trim($formattedNumber.' '.$symbol);
        }

        return trim($symbol.' '.$formattedNumber);
    }

    /** Nomor dengan pemisah ribuan/desimal tanpa simbol (mis. kurs). */
    public function formatDecimal(?string $amount, int $fractionDigits = 2): string
    {
        if ($amount === null || $amount === '') {
            return '—';
        }

        $normalized = bcadd((string) $amount, '0', $fractionDigits);

        return $this->formatDecimalInternal($normalized, $fractionDigits);
    }

    private function formatDecimalInternal(string $normalized, int $fractionDigits): string
    {
        $sign = '';
        if (str_starts_with($normalized, '-')) {
            $sign = '-';
            $normalized = substr($normalized, 1);
        }

        $parts = explode('.', $normalized, 2);
        $intPart = $parts[0] !== '' ? $parts[0] : '0';
        $frac = isset($parts[1]) ? substr(str_pad($parts[1], $fractionDigits, '0'), 0, $fractionDigits) : str_repeat('0', $fractionDigits);

        $thousand = $this->resolveThousandSep();
        $decimal = $this->resolveDecimalSep();

        $intFormatted = $this->addThousandSeparators($intPart, $thousand);

        return $sign.$intFormatted.$decimal.$frac;
    }

    private function addThousandSeparators(string $intPart, string $thousandSep): string
    {
        $negative = str_starts_with($intPart, '-');
        $n = $negative ? substr($intPart, 1) : $intPart;
        if ($n === '') {
            $n = '0';
        }

        $chunks = str_split(strrev($n), 3);
        $joined = implode($thousandSep, $chunks);

        return ($negative ? '-' : '').strrev($joined);
    }

    private function resolveThousandSep(): string
    {
        $v = $this->settings->get(SettingKeys::CURRENCY_THOUSAND_SEP);

        return $v !== null && $v !== '' ? $v : '.';
    }

    private function resolveDecimalSep(): string
    {
        $v = $this->settings->get(SettingKeys::CURRENCY_DECIMAL_SEP);

        return $v !== null && $v !== '' ? $v : ',';
    }

    /** @return 'prefix'|'suffix' */
    private function resolveSymbolPosition(): string
    {
        $v = $this->settings->get(SettingKeys::CURRENCY_SYMBOL_POSITION);

        return $v === 'suffix' ? 'suffix' : 'prefix';
    }

    private function resolveSymbol(string $currencyCode): string
    {
        return match ($currencyCode) {
            'IDR' => $this->settings->get(SettingKeys::CURRENCY_SYMBOL_IDR) ?: 'Rp',
            'USD' => $this->settings->get(SettingKeys::CURRENCY_SYMBOL_USD) ?: '$',
            default => $currencyCode.' ',
        };
    }
}
