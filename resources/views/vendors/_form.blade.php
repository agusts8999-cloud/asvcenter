@php
    $vendor = $vendor ?? null;
    $vendorTypeOptions = $vendorTypeOptions ?? [];
    $typeDefault = $vendorTypeOptions[0] ?? 'vps';
    $selectedTypes = old('types', $vendor?->types ?? [$typeDefault]);
    if (! is_array($selectedTypes)) {
        $selectedTypes = [$typeDefault];
    }
    $selectSize = min(max(count($vendorTypeOptions), 3), 10);
@endphp
<label for="name">{{ __('forms.fields.name') }}</label>
<input id="name" name="name" value="{{ old('name', $vendor?->name) }}" required>

@if ($vendor && $vendor->code)
    <label for="code">{{ __('forms.fields.barcode_code') }}</label>
    <input id="code" name="code" value="{{ old('code', $vendor->code) }}" maxlength="40">
    <p class="muted" style="margin:4px 0 0;font-size:12px">{{ __('forms.help.barcode_code') }}</p>
@endif

<label for="website">{{ __('forms.fields.website') }}</label>
<input id="website" name="website" value="{{ old('website', $vendor?->website) }}">

<label for="currency">{{ __('forms.fields.currency') }}</label>
<select id="currency" name="currency" required>
    @foreach (['USD' => $currencySymbolUsd ?? '$', 'IDR' => $currencySymbolIdr ?? 'Rp'] as $code => $sym)
        <option value="{{ $code }}" @selected(old('currency', $vendor?->currency ?? 'USD') === $code)>{{ __('forms.enums.currency_option', ['symbol' => $sym]) }}</option>
    @endforeach
</select>

<label for="types">{{ __('forms.fields.type') }}</label>
<select id="types" name="types[]" multiple required size="{{ $selectSize }}">
    @foreach ($vendorTypeOptions as $t)
        <option value="{{ $t }}" @selected(in_array($t, $selectedTypes, true))>{{ \App\Support\CatalogOptions::typeOptionLabel($t) }}</option>
    @endforeach
</select>
<p class="muted" style="margin:4px 0 0;font-size:12px">{{ __('forms.help.vendor_types_multiselect') }}</p>

<label for="registered_at">{{ __('forms.fields.registered_at') }}</label>
<input id="registered_at" class="js-calendar-date" type="text" name="registered_at" value="{{ old('registered_at', optional($vendor?->registered_at)?->toDateString()) }}" autocomplete="off" readonly>

<label for="notes">{{ __('forms.fields.notes') }}</label>
<textarea id="notes" name="notes" rows="4">{{ old('notes', $vendor?->notes) }}</textarea>
