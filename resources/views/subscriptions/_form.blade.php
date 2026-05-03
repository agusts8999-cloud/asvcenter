@php
    $symUsd = $currencySymbolUsd ?? '$';
    $symIdr = $currencySymbolIdr ?? 'Rp';
    $sub = $subscription ?? null;
    $vCur = $sub?->vendor?->currency ?? 'USD';
    $priceSym = $vCur === 'IDR' ? $symIdr : $symUsd;
@endphp
<label for="vendor_id">{{ __('forms.fields.vendor_id') }}</label>
<select id="vendor_id" name="vendor_id" required>
    @foreach ($vendors as $v)
        <option
            value="{{ $v->id }}"
            data-currency="{{ $v->currency }}"
            @selected((string) old('vendor_id', $subscription?->vendor_id) === (string) $v->id)
        >{{ $v->name }}</option>
    @endforeach
</select>

<label for="service_id">{{ __('forms.fields.service_id') }} <span class="muted">{{ __('forms.common.optional_in_parens') }}</span></label>
<p class="muted" style="margin:4px 0 8px;font-size:12px">{{ __('forms.help.service_optional') }}</p>
<select id="service_id" name="service_id">
    <option value="">{{ __('forms.common.none') }}</option>
    @foreach ($services as $s)
        <option value="{{ $s->id }}" @selected((string) old('service_id', $subscription?->service_id) === (string) $s->id)>
            {{ $s->name }} — {{ $s->vendor?->name }}
        </option>
    @endforeach
</select>

<label for="name">{{ __('forms.fields.name') }}</label>
<input id="name" name="name" value="{{ old('name', $subscription?->name) }}" required>

@if ($subscription && $subscription->code)
    <label for="code">{{ __('forms.fields.barcode_code') }}</label>
    <input id="code" name="code" value="{{ old('code', $subscription->code) }}" maxlength="40">
    <p class="muted" style="margin:4px 0 0;font-size:12px">{{ __('forms.help.barcode_code') }}</p>
@endif

<label for="price_usd" id="label_subscription_price">{{ __('forms.fields.price_vendor_currency', ['symbol' => $priceSym]) }}</label>
<input
    id="price_usd"
    class="js-money-input"
    type="text"
    inputmode="decimal"
    autocomplete="off"
    name="price_usd"
    value="{{ old('price_usd', $subscription?->price_usd) }}"
    required
>

<label for="billing_cycle">{{ __('forms.fields.billing_cycle') }}</label>
<select id="billing_cycle" name="billing_cycle" required>
    @foreach (['monthly', 'yearly', 'usage'] as $c)
        <option value="{{ $c }}" @selected(old('billing_cycle', $subscription?->billing_cycle ?? 'monthly') === $c)>{{ __('forms.enums.billing_cycle.'.$c) }}</option>
    @endforeach
</select>

<label for="plan_start_date">{{ __('forms.fields.plan_start_date') }}</label>
<input id="plan_start_date" class="js-calendar-date" type="text" name="plan_start_date" value="{{ old('plan_start_date') }}" placeholder="" autocomplete="off" readonly>

<label for="plan_term_months">{{ __('forms.fields.plan_term_months') }}</label>
<input id="plan_term_months" type="number" name="plan_term_months" min="1" max="240" value="{{ old('plan_term_months') }}">
<p class="muted" style="margin:4px 0 8px;font-size:12px">{{ __('forms.help.planning_auto') }}</p>

<label for="next_due_date">{{ __('forms.fields.next_due_date') }}</label>
<input id="next_due_date" class="js-calendar-date" type="text" name="next_due_date" value="{{ old('next_due_date', optional($subscription?->next_due_date)?->toDateString()) }}" required placeholder="" autocomplete="off" readonly>

<div class="form-checkbox-row">
    <input type="hidden" name="auto_renew" value="0">
    <label for="auto_renew" class="form-checkbox-label">
        <input id="auto_renew" class="form-checkbox-input" type="checkbox" name="auto_renew" value="1" @checked(old('auto_renew', $subscription?->auto_renew))>
        <span class="form-checkbox-text">{{ __('forms.fields.auto_renew') }}</span>
    </label>
</div>

<script>
(function () {
  var vendors = document.getElementById('vendor_id');
  var label = document.getElementById('label_subscription_price');
  if (!vendors || !label) return;
  var priceTemplates = {
    USD: @json(__('forms.fields.price_vendor_currency', ['symbol' => $symUsd])),
    IDR: @json(__('forms.fields.price_vendor_currency', ['symbol' => $symIdr]))
  };
  function syncPriceLabel() {
    var opt = vendors.options[vendors.selectedIndex];
    var cur = opt ? opt.getAttribute('data-currency') : 'USD';
    label.textContent = priceTemplates[cur] || priceTemplates.USD;
  }
  vendors.addEventListener('change', syncPriceLabel);
  syncPriceLabel();
})();
</script>
