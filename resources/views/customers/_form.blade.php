@php
    $customer = $customer ?? null;
@endphp

<label for="name">{{ __('forms.fields.name') }}</label>
<input id="name" name="name" value="{{ old('name', $customer?->name) }}" required maxlength="255">

<label for="phone">{{ __('customers.phone') }}</label>
<input id="phone" name="phone" value="{{ old('phone', $customer?->phone) }}" maxlength="64" autocomplete="tel">

<label for="email">{{ __('forms.fields.email') }}</label>
<input id="email" type="email" name="email" value="{{ old('email', $customer?->email) }}" maxlength="255" autocomplete="email">

<label for="website">{{ __('forms.fields.website') }}</label>
<input id="website" name="website" value="{{ old('website', $customer?->website) }}" maxlength="2048" placeholder="https://">

<label for="address">{{ __('customers.address') }}</label>
<textarea id="address" name="address" rows="3" maxlength="5000">{{ old('address', $customer?->address) }}</textarea>

<label for="service_id">{{ __('customers.package') }}</label>
<select id="service_id" name="service_id">
    <option value="">{{ __('forms.common.none') }}</option>
    @foreach ($services as $svc)
        <option value="{{ $svc->id }}" @selected((string) old('service_id', $customer?->service_id) === (string) $svc->id)>
            {{ $svc->name }}
        </option>
    @endforeach
</select>

<label for="sales_id">{{ __('sales.title_single') }}</label>
<p class="muted" style="margin:4px 0 8px;font-size:12px">{{ __('customers.sales_hint') }}</p>
<select id="sales_id" name="sales_id">
    <option value="">{{ __('forms.common.none') }}</option>
    @foreach (($sales ?? collect()) as $sp)
        <option value="{{ $sp->id }}" @selected((string) old('sales_id', $customer?->sales_id) === (string) $sp->id)>
            {{ $sp->name }} — {{ __('sales.commission.'.$sp->commission_type) }}
        </option>
    @endforeach
</select>

@if ($customer && $customer->code)
    <label for="code">{{ __('forms.fields.barcode_code') }}</label>
    <input id="code" name="code" value="{{ old('code', $customer->code) }}" maxlength="40">
    <p class="muted" style="margin:4px 0 0;font-size:12px">{{ __('forms.help.barcode_code') }}</p>
@endif

<label for="registered_at">{{ __('customers.registered_at') }}</label>
<input id="registered_at" class="js-calendar-date" type="text" name="registered_at" value="{{ old('registered_at', optional($customer?->registered_at)?->toDateString()) }}" autocomplete="off" readonly>

<label for="subscription_started_at">{{ __('customers.subscription_started_at') }}</label>
<input id="subscription_started_at" class="js-calendar-date" type="text" name="subscription_started_at" value="{{ old('subscription_started_at', optional($customer?->subscription_started_at)?->toDateString()) }}" autocomplete="off" readonly>

<label for="subscription_ends_at">{{ __('customers.subscription_ends_at') }}</label>
<input id="subscription_ends_at" class="js-calendar-date" type="text" name="subscription_ends_at" value="{{ old('subscription_ends_at', optional($customer?->subscription_ends_at)?->toDateString()) }}" autocomplete="off" readonly>
