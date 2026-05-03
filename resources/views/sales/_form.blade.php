@php
    $sale = $sale ?? null;
@endphp

<label for="name">{{ __('forms.fields.name') }}</label>
<input id="name" name="name" value="{{ old('name', $sale?->name) }}" required maxlength="255">

@if ($sale && $sale->code)
    <label for="code">{{ __('forms.fields.barcode_code') }}</label>
    <input id="code" name="code" value="{{ old('code', $sale->code) }}" maxlength="40">
    <p class="muted" style="margin:4px 0 0;font-size:12px">{{ __('forms.help.barcode_code') }}</p>
@endif

<label for="email">{{ __('forms.fields.email') }}</label>
<input id="email" type="email" name="email" value="{{ old('email', $sale?->email) }}" maxlength="255" autocomplete="email">

<label for="phone">{{ __('customers.phone') }}</label>
<input id="phone" name="phone" value="{{ old('phone', $sale?->phone) }}" maxlength="64" autocomplete="tel">

<label for="address">{{ __('customers.address') }}</label>
<textarea id="address" name="address" rows="3" maxlength="5000">{{ old('address', $sale?->address) }}</textarea>

<label for="commission_type">{{ __('sales.commission_type') }}</label>
<p class="muted" style="margin:4px 0 8px;font-size:12px">{{ __('sales.commission_type_hint') }}</p>
<select id="commission_type" name="commission_type" required>
    @foreach (['subscription' => __('sales.commission.subscription'), 'one_time' => __('sales.commission.one_time')] as $val => $label)
        <option value="{{ $val }}" @selected(old('commission_type', $sale?->commission_type ?? 'subscription') === $val)>{{ $label }}</option>
    @endforeach
</select>
