@extends('layouts.app')

@section('title', __('settings.tabs.currency'))

@section('content')
    @include('settings._tabs')
    <h1>{{ __('settings.currency.title') }}</h1>

    <div class="card">
        <form method="post" action="{{ route('settings.currency.update') }}">
            @csrf
            <label for="default_code">{{ __('settings.currency.default') }}</label>
            <input id="default_code" name="default_code" type="text" maxlength="3" value="{{ old('default_code', $defaultCode) }}" required>

            <label for="thousand_separator">{{ __('settings.currency.thousand_sep') }}</label>
            <select id="thousand_separator" name="thousand_separator" required>
                <option value="." @selected(old('thousand_separator', $thousandSeparator) === '.')>{{ __('settings.currency.sep_dot') }}</option>
                <option value="," @selected(old('thousand_separator', $thousandSeparator) === ',')>{{ __('settings.currency.sep_comma') }}</option>
                <option value=" " @selected(old('thousand_separator', $thousandSeparator) === ' ')>{{ __('settings.currency.sep_space') }}</option>
            </select>

            <label for="decimal_separator">{{ __('settings.currency.decimal_sep') }}</label>
            <select id="decimal_separator" name="decimal_separator" required>
                <option value="." @selected(old('decimal_separator', $decimalSeparator) === '.')>{{ __('settings.currency.sep_dot') }}</option>
                <option value="," @selected(old('decimal_separator', $decimalSeparator) === ',')>{{ __('settings.currency.sep_comma') }}</option>
            </select>

            <label for="symbol_position">{{ __('settings.currency.symbol_position') }}</label>
            <select id="symbol_position" name="symbol_position" required>
                <option value="prefix" @selected(old('symbol_position', $symbolPosition) === 'prefix')>{{ __('settings.currency.symbol_prefix') }}</option>
                <option value="suffix" @selected(old('symbol_position', $symbolPosition) === 'suffix')>{{ __('settings.currency.symbol_suffix') }}</option>
            </select>

            <label for="symbol_idr">{{ __('settings.currency.symbol_idr') }}</label>
            <input id="symbol_idr" name="symbol_idr" type="text" maxlength="12" value="{{ old('symbol_idr', $symbolIdr) }}" required>

            <label for="symbol_usd">{{ __('settings.currency.symbol_usd') }}</label>
            <input id="symbol_usd" name="symbol_usd" type="text" maxlength="12" value="{{ old('symbol_usd', $symbolUsd) }}" required>

            <label for="display_format">{{ __('settings.currency.format') }}</label>
            <p class="muted" style="margin:4px 0 8px;font-size:12px">{{ __('settings.currency.format_help') }}</p>
            <input id="display_format" name="display_format" type="text" value="{{ old('display_format', $displayFormat) }}">

            <div class="card" style="margin-top:16px;background:#0b1220">
                <p class="muted" style="margin:0 0 8px">{{ __('settings.currency.preview') }}</p>
                <p style="margin:0">{{ format_currency('1234567.89', 'IDR') }} · {{ format_currency('1234.56', 'USD') }} · {{ format_decimal_display('16500.50', 2) }}</p>
            </div>

            <div style="margin-top:12px">
                <button type="submit">{{ __('settings.currency.save') }}</button>
            </div>
        </form>
    </div>
@endsection
